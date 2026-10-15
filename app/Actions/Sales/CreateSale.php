<?php

namespace App\Actions\Sales;

use App\Actions\Products\ValidationException;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\StockMovement;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreateSale
{
    /**
     * @param  array{customer_id?: int|null, sale_date: string, due_date?: string|null, note?: string|null, lines: array<int, array{product_id: int, quantity: string, unit_id: int, unit_price: string}>, payments: array<int, array{payment_method_id: int, amount: string, payment_date: string, note?: string|null}>}  $data
     */
    public function handle(Shop $shop, array $data): Sale
    {
        $validated = Validator::make($data, [
            'customer_id' => ['nullable', 'integer'],
            'sale_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.product_id' => ['required', 'integer'],
            'lines.*.quantity' => ['required', 'numeric', 'gt:0'],
            'lines.*.unit_id' => ['required', 'integer'],
            'lines.*.unit_price' => ['required', 'numeric', 'min:0'],
            'payments' => ['sometimes', 'array'],
            'payments.*.payment_method_id' => ['required', 'integer'],
            'payments.*.amount' => ['required', 'numeric', 'gt:0'],
            'payments.*.payment_date' => ['required', 'date'],
            'payments.*.note' => ['nullable', 'string'],
        ])->validate();

        $payments = $validated['payments'] ?? [];

        $productIds = collect($validated['lines'])->pluck('product_id')->unique();
        if ($productIds->count() !== count($validated['lines'])) {
            throw ValidationException::withMessages([
                'lines' => 'The same product cannot appear twice in one sale.',
            ]);
        }

        $products = $shop->products()->whereIn('id', $productIds)->get()->keyBy('id');
        if ($products->count() !== $productIds->count()) {
            throw ValidationException::withMessages([
                'lines' => 'One or more products are not available.',
            ]);
        }

        $methods = $shop->paymentMethods()->pluck('name', 'id');
        foreach ($payments as $payment) {
            if (! $methods->has($payment['payment_method_id'])) {
                throw ValidationException::withMessages([
                    'payments' => 'One or more payment methods are not available.',
                ]);
            }
        }

        // Server-side totals. Never trust browser math.
        $computedLines = [];
        $total = '0.00';
        foreach ($validated['lines'] as $line) {
            $product = $products[$line['product_id']];
            $unit = $shop->units()->find($line['unit_id']);

            $isPrimary = $unit && (int) $unit->id === (int) $product->primary_unit_id;
            $isSecondary = $product->secondary_unit_id && $unit && (int) $unit->id === (int) $product->secondary_unit_id;
            if (! $isPrimary && ! $isSecondary) {
                throw ValidationException::withMessages([
                    'lines' => "Invalid unit for {$product->name}.",
                ]);
            }

            $baseQty = Quantity::toBase((string) $line['quantity'], $product->conversion_rate, $isPrimary);
            $lineTotal = Money::mul((string) $line['quantity'], (string) $line['unit_price']);
            $total = Money::add($total, $lineTotal);

            $computedLines[] = [
                'product' => $product,
                'unit_name' => $unit->name,
                'quantity' => Quantity::round((string) $line['quantity']),
                'base_quantity' => $baseQty,
                'unit_price' => Money::round((string) $line['unit_price']),
                'line_total' => $lineTotal,
            ];
        }

        $paid = '0.00';
        foreach ($payments as $payment) {
            $paid = Money::add($paid, (string) $payment['amount']);
        }

        if (Money::cmp($paid, $total) > 0) {
            throw ValidationException::withMessages([
                'payments' => 'Payment total cannot exceed the sale total.',
            ]);
        }

        $outstanding = Money::sub($total, $paid);

        $customer = null;
        if (Money::cmp($outstanding, '0') > 0) {
            if (empty($validated['customer_id'])) {
                throw ValidationException::withMessages([
                    'customer_id' => 'This sale requires a customer because it has an outstanding balance.',
                ]);
            }
            if (empty($validated['due_date'])) {
                throw ValidationException::withMessages([
                    'due_date' => 'A due date is required when the sale has an outstanding balance.',
                ]);
            }
            $customer = $shop->customers()->findOrFail($validated['customer_id']);
        }

        return DB::transaction(function () use ($shop, $validated, $payments, $computedLines, $total, $paid, $outstanding, $customer, $methods) {
            // Lock in a deterministic order, then re-check stock.
            $locked = Product::whereIn('id', $computedLines ? collect($computedLines)->map(fn ($l) => $l['product']->id)->sort()->values() : [])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($computedLines as $line) {
                $current = (string) $locked[$line['product']->id]->current_stock;
                if (Quantity::cmp($current, $line['base_quantity']) < 0) {
                    throw ValidationException::forInsufficientStock(
                        $line['product']->name,
                        Quantity::trim($current).' '.$line['product']->primaryUnit->name
                    );
                }
            }

            $sale = $shop->sales()->create([
                'customer_id' => $customer?->id,
                'reference' => 'TEMP',
                'sale_date' => $validated['sale_date'],
                'subtotal' => $total,
                'total' => $total,
                'paid_amount' => $paid,
                'outstanding_amount' => $outstanding,
                'status' => Sale::statusFor($total, $paid),
                'due_date' => Money::cmp($outstanding, '0') > 0 ? $validated['due_date'] : null,
                'note' => $validated['note'] ?? null,
            ]);
            $sale->reference = 'SALE-'.str_pad((string) $sale->id, 6, '0', STR_PAD_LEFT);
            $sale->save();

            foreach ($computedLines as $line) {
                $product = $locked[$line['product']->id];

                $sale->lines()->create([
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'unit_name_snapshot' => $line['unit_name'],
                    'conversion_rate_snapshot' => $product->conversion_rate,
                    'quantity' => $line['quantity'],
                    'base_quantity' => $line['base_quantity'],
                    'unit_price' => $line['unit_price'],
                    'line_total' => $line['line_total'],
                ]);

                $product->current_stock = Quantity::sub((string) $product->current_stock, $line['base_quantity']);
                $product->save();

                $shop->stockMovements()->create([
                    'product_id' => $product->id,
                    'movement_type' => StockMovement::TYPE_SALE,
                    'quantity' => $line['quantity'],
                    'unit_name_snapshot' => $line['unit_name'],
                    'base_quantity' => Quantity::round(bcsub('0', $line['base_quantity'], 8)),
                    'movement_date' => $validated['sale_date'],
                    'reference_type' => 'Sale',
                    'reference_id' => $sale->id,
                    'reference_label' => $sale->reference,
                ]);
            }

            foreach ($payments as $payment) {
                $sale->payments()->create([
                    'payment_method_id' => $payment['payment_method_id'],
                    'payment_method_name_snapshot' => $methods[$payment['payment_method_id']],
                    'amount' => Money::round((string) $payment['amount']),
                    'payment_date' => $payment['payment_date'],
                    'note' => $payment['note'] ?? null,
                ]);
            }

            return $sale->refresh();
        });
    }
}
