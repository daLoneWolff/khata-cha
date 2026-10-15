<?php

namespace App\Actions\Returns;

use App\Actions\Products\ValidationException;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\StockMovement;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreateSaleReturn
{
    /**
     * @param  array{sale_id: int, return_date: string, note?: string|null, refund_method_id?: int|null, lines: array<int, array{sale_line_id: int, quantity: string}>}  $data
     */
    public function handle(Shop $shop, array $data): \App\Models\SaleReturn
    {
        $validated = Validator::make($data, [
            'sale_id' => ['required', 'integer'],
            'return_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
            'refund_method_id' => ['nullable', 'integer'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.sale_line_id' => ['required', 'integer'],
            'lines.*.quantity' => ['required', 'numeric', 'gt:0'],
        ])->validate();

        $sale = $shop->sales()->with('lines')->findOrFail($validated['sale_id']);
        $saleLines = $sale->lines->keyBy('id');

        $lineIds = collect($validated['lines'])->pluck('sale_line_id');
        if ($lineIds->unique()->count() !== $lineIds->count()) {
            throw ValidationException::withMessages([
                'lines' => 'The same sale line cannot appear twice in one return.',
            ]);
        }

        // Already-returned base quantities per sale line.
        $alreadyReturned = \App\Models\SaleReturnLine::whereIn('sale_line_id', $lineIds)
            ->selectRaw('sale_line_id, SUM(base_quantity) as returned')
            ->groupBy('sale_line_id')
            ->pluck('returned', 'sale_line_id');

        $computedLines = [];
        $total = '0.00';
        foreach ($validated['lines'] as $line) {
            $saleLine = $saleLines->get($line['sale_line_id']);
            if (! $saleLine) {
                throw ValidationException::withMessages([
                    'lines' => 'One or more sale lines do not belong to this sale.',
                ]);
            }

            // Return in the sale line's own unit; base via the frozen conversion.
            $isPrimary = $saleLine->unit_name_snapshot === $saleLine->product->primaryUnit->name;
            $baseQty = Quantity::toBase((string) $line['quantity'], $saleLine->conversion_rate_snapshot, $isPrimary);

            $returnable = Quantity::sub((string) $saleLine->base_quantity, (string) ($alreadyReturned[$saleLine->id] ?? '0'));
            if (Quantity::cmp($baseQty, $returnable) > 0) {
                throw ValidationException::withMessages([
                    'lines' => "Cannot return more than the remaining {$saleLine->product_name_snapshot} from this sale.",
                ]);
            }

            $lineTotal = Money::mul((string) $line['quantity'], (string) $saleLine->unit_price);
            $total = Money::add($total, $lineTotal);

            $computedLines[] = [
                'sale_line' => $saleLine,
                'quantity' => Quantity::round((string) $line['quantity']),
                'base_quantity' => $baseQty,
                'line_total' => $lineTotal,
            ];
        }

        // The return eats the remaining receivable first; whatever does
        // not fit is handed back as a cash refund.
        $receivable = Money::sub((string) $sale->outstanding_amount, (string) $sale->customerPaymentAllocations()->sum('amount'));
        $receivable = Money::cmp($receivable, '0') < 0 ? '0.00' : $receivable;
        $refundAmount = Money::sub($total, Money::cmp($total, $receivable) >= 0 ? $receivable : $total);
        $refundAmount = Money::cmp($refundAmount, '0') > 0 ? $refundAmount : '0.00';

        $refundMethod = null;
        if (Money::cmp($refundAmount, '0') > 0) {
            if (empty($validated['refund_method_id'])) {
                throw ValidationException::withMessages([
                    'refund_method_id' => 'This return exceeds what the customer still owes, so choose how to hand back NPR '.number_format($refundAmount, 2).'.',
                ]);
            }
            $refundMethod = $shop->paymentMethods()->findOrFail($validated['refund_method_id']);
        }

        return DB::transaction(function () use ($shop, $validated, $sale, $computedLines, $total, $refundAmount, $refundMethod) {
            $productIds = collect($computedLines)->map(fn ($l) => $l['sale_line']->product_id)->sort()->values();
            $locked = Product::whereIn('id', $productIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $return = $shop->saleReturns()->create([
                'sale_id' => $sale->id,
                'reference' => 'TEMP',
                'return_date' => $validated['return_date'],
                'total' => $total,
                'note' => $validated['note'] ?? null,
            ]);
            $return->reference = 'RET-S-'.str_pad((string) $return->id, 6, '0', STR_PAD_LEFT);
            $return->save();

            if ($refundMethod) {
                $refund = $shop->saleRefunds()->create([
                    'sale_return_id' => $return->id,
                    'reference' => 'TEMP',
                    'payment_method_id' => $refundMethod->id,
                    'payment_method_name_snapshot' => $refundMethod->name,
                    'amount' => $refundAmount,
                    'refund_date' => $validated['return_date'],
                ]);
                $refund->reference = 'REF-S-'.str_pad((string) $refund->id, 6, '0', STR_PAD_LEFT);
                $refund->save();
            }

            foreach ($computedLines as $line) {
                $product = $locked[$line['sale_line']->product_id];

                $return->lines()->create([
                    'product_id' => $product->id,
                    'sale_line_id' => $line['sale_line']->id,
                    'product_name_snapshot' => $product->name,
                    'unit_name_snapshot' => $line['sale_line']->unit_name_snapshot,
                    'quantity' => $line['quantity'],
                    'base_quantity' => $line['base_quantity'],
                    'unit_price' => $line['sale_line']->unit_price,
                    'line_total' => $line['line_total'],
                ]);

                $product->current_stock = Quantity::add((string) $product->current_stock, $line['base_quantity']);
                $product->save();

                $shop->stockMovements()->create([
                    'product_id' => $product->id,
                    'movement_type' => StockMovement::TYPE_SALE_RETURN,
                    'quantity' => $line['quantity'],
                    'unit_name_snapshot' => $line['sale_line']->unit_name_snapshot,
                    'base_quantity' => $line['base_quantity'],
                    'movement_date' => $validated['return_date'],
                    'reference_type' => 'SaleReturn',
                    'reference_id' => $return->id,
                    'reference_label' => $return->reference,
                ]);
            }

            return $return->refresh();
        });
    }
}
