<?php

namespace App\Actions\Purchases;

use App\Actions\Products\ValidationException;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Shop;
use App\Models\StockMovement;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreatePurchase
{
    /**
     * @param  array{supplier_id: int, purchase_date: string, due_date?: string|null, note?: string|null, lines: array<int, array{product_id: int, quantity: string, unit_id: int, unit_price: string}>, payments: array<int, array{payment_method_id: int, amount: string, payment_date: string, note?: string|null}>}  $data
     */
    public function handle(Shop $shop, array $data): Purchase
    {
        $validated = Validator::make($data, [
            'supplier_id' => ['required', 'integer'],
            'purchase_date' => ['required', 'date'],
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

        $supplier = $shop->suppliers()->findOrFail($validated['supplier_id']);

        $productIds = collect($validated['lines'])->pluck('product_id')->unique();
        if ($productIds->count() !== count($validated['lines'])) {
            throw ValidationException::withMessages([
                'lines' => 'The same product cannot appear twice in one purchase.',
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
                'payments' => 'Payment total cannot exceed the purchase total.',
            ]);
        }

        $outstanding = Money::sub($total, $paid);

        if (Money::cmp($outstanding, '0') > 0 && empty($validated['due_date'])) {
            throw ValidationException::withMessages([
                'due_date' => 'A due date is required when the purchase has an outstanding balance.',
            ]);
        }

        return DB::transaction(function () use ($shop, $validated, $payments, $computedLines, $total, $paid, $outstanding, $supplier, $methods) {
            $locked = Product::whereIn('id', collect($computedLines)->map(fn ($l) => $l['product']->id)->sort()->values())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $purchase = $shop->purchases()->create([
                'supplier_id' => $supplier->id,
                'reference' => 'TEMP',
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $total,
                'total' => $total,
                'paid_amount' => $paid,
                'outstanding_amount' => $outstanding,
                'status' => Purchase::statusFor($total, $paid),
                'due_date' => Money::cmp($outstanding, '0') > 0 ? $validated['due_date'] : null,
                'note' => $validated['note'] ?? null,
            ]);
            $purchase->reference = 'PUR-'.str_pad((string) $purchase->id, 6, '0', STR_PAD_LEFT);
            $purchase->save();

            foreach ($computedLines as $line) {
                $product = $locked[$line['product']->id];

                $purchase->lines()->create([
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'unit_name_snapshot' => $line['unit_name'],
                    'conversion_rate_snapshot' => $product->conversion_rate,
                    'quantity' => $line['quantity'],
                    'base_quantity' => $line['base_quantity'],
                    'unit_price' => $line['unit_price'],
                    'line_total' => $line['line_total'],
                ]);

                $product->current_stock = Quantity::add((string) $product->current_stock, $line['base_quantity']);
                $product->save();

                $shop->stockMovements()->create([
                    'product_id' => $product->id,
                    'movement_type' => StockMovement::TYPE_PURCHASE,
                    'quantity' => $line['quantity'],
                    'unit_name_snapshot' => $line['unit_name'],
                    'base_quantity' => $line['base_quantity'],
                    'movement_date' => $validated['purchase_date'],
                    'reference_type' => 'Purchase',
                    'reference_id' => $purchase->id,
                    'reference_label' => $purchase->reference,
                ]);
            }

            foreach ($payments as $payment) {
                $purchase->payments()->create([
                    'payment_method_id' => $payment['payment_method_id'],
                    'payment_method_name_snapshot' => $methods[$payment['payment_method_id']],
                    'amount' => Money::round((string) $payment['amount']),
                    'payment_date' => $payment['payment_date'],
                    'note' => $payment['note'] ?? null,
                ]);
            }

            return $purchase->refresh();
        });
    }
}
