<?php

namespace App\Actions\Returns;

use App\Actions\Products\ValidationException;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Shop;
use App\Models\StockMovement;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreatePurchaseReturn
{
    /**
     * @param  array{purchase_id: int, return_date: string, note?: string|null, refund_method_id?: int|null, lines: array<int, array{purchase_line_id: int, quantity: string}>}  $data
     */
    public function handle(Shop $shop, array $data): \App\Models\PurchaseReturn
    {
        $validated = Validator::make($data, [
            'purchase_id' => ['required', 'integer'],
            'return_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
            'refund_method_id' => ['nullable', 'integer'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.purchase_line_id' => ['required', 'integer'],
            'lines.*.quantity' => ['required', 'numeric', 'gt:0'],
        ])->validate();

        $purchase = $shop->purchases()->with('lines')->findOrFail($validated['purchase_id']);
        $purchaseLines = $purchase->lines->keyBy('id');

        $lineIds = collect($validated['lines'])->pluck('purchase_line_id');
        if ($lineIds->unique()->count() !== $lineIds->count()) {
            throw ValidationException::withMessages([
                'lines' => 'The same purchase line cannot appear twice in one return.',
            ]);
        }

        $alreadyReturned = \App\Models\PurchaseReturnLine::whereIn('purchase_line_id', $lineIds)
            ->selectRaw('purchase_line_id, SUM(base_quantity) as returned')
            ->groupBy('purchase_line_id')
            ->pluck('returned', 'purchase_line_id');

        $computedLines = [];
        $total = '0.00';
        foreach ($validated['lines'] as $line) {
            $purchaseLine = $purchaseLines->get($line['purchase_line_id']);
            if (! $purchaseLine) {
                throw ValidationException::withMessages([
                    'lines' => 'One or more purchase lines do not belong to this purchase.',
                ]);
            }

            $isPrimary = $purchaseLine->unit_name_snapshot === $purchaseLine->product->primaryUnit->name;
            $baseQty = Quantity::toBase((string) $line['quantity'], $purchaseLine->conversion_rate_snapshot, $isPrimary);

            $returnable = Quantity::sub((string) $purchaseLine->base_quantity, (string) ($alreadyReturned[$purchaseLine->id] ?? '0'));
            if (Quantity::cmp($baseQty, $returnable) > 0) {
                throw ValidationException::withMessages([
                    'lines' => "Cannot return more than the remaining {$purchaseLine->product_name_snapshot} from this purchase.",
                ]);
            }

            $lineTotal = Money::mul((string) $line['quantity'], (string) $purchaseLine->unit_price);
            $total = Money::add($total, $lineTotal);

            $computedLines[] = [
                'purchase_line' => $purchaseLine,
                'quantity' => Quantity::round((string) $line['quantity']),
                'base_quantity' => $baseQty,
                'line_total' => $lineTotal,
            ];
        }

        $payable = Money::sub((string) $purchase->outstanding_amount, (string) $purchase->supplierPaymentAllocations()->sum('amount'));
        $payable = Money::cmp($payable, '0') < 0 ? '0.00' : $payable;
        $refundAmount = Money::sub($total, Money::cmp($total, $payable) >= 0 ? $payable : $total);
        $refundAmount = Money::cmp($refundAmount, '0') > 0 ? $refundAmount : '0.00';

        $refundMethod = null;
        if (Money::cmp($refundAmount, '0') > 0) {
            if (empty($validated['refund_method_id'])) {
                throw ValidationException::withMessages([
                    'refund_method_id' => 'This return exceeds what is still owed, so choose how the supplier pays back NPR '.number_format($refundAmount, 2).'.',
                ]);
            }
            $refundMethod = $shop->paymentMethods()->findOrFail($validated['refund_method_id']);
        }

        return DB::transaction(function () use ($shop, $validated, $purchase, $computedLines, $total, $refundAmount, $refundMethod) {
            $productIds = collect($computedLines)->map(fn ($l) => $l['purchase_line']->product_id)->sort()->values();
            $locked = Product::whereIn('id', $productIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            foreach ($computedLines as $line) {
                $current = (string) $locked[$line['purchase_line']->product_id]->current_stock;
                if (Quantity::cmp($current, $line['base_quantity']) < 0) {
                    throw ValidationException::forInsufficientStock(
                        $line['purchase_line']->product_name_snapshot,
                        Quantity::trim($current)
                    );
                }
            }

            $return = $shop->purchaseReturns()->create([
                'purchase_id' => $purchase->id,
                'reference' => 'TEMP',
                'return_date' => $validated['return_date'],
                'total' => $total,
                'note' => $validated['note'] ?? null,
            ]);
            $return->reference = 'RET-P-'.str_pad((string) $return->id, 6, '0', STR_PAD_LEFT);
            $return->save();

            if ($refundMethod) {
                $refund = $shop->purchaseRefunds()->create([
                    'purchase_return_id' => $return->id,
                    'reference' => 'TEMP',
                    'payment_method_id' => $refundMethod->id,
                    'payment_method_name_snapshot' => $refundMethod->name,
                    'amount' => $refundAmount,
                    'refund_date' => $validated['return_date'],
                ]);
                $refund->reference = 'REF-P-'.str_pad((string) $refund->id, 6, '0', STR_PAD_LEFT);
                $refund->save();
            }

            foreach ($computedLines as $line) {
                $product = $locked[$line['purchase_line']->product_id];

                $return->lines()->create([
                    'product_id' => $product->id,
                    'purchase_line_id' => $line['purchase_line']->id,
                    'product_name_snapshot' => $product->name,
                    'unit_name_snapshot' => $line['purchase_line']->unit_name_snapshot,
                    'quantity' => $line['quantity'],
                    'base_quantity' => $line['base_quantity'],
                    'unit_price' => $line['purchase_line']->unit_price,
                    'line_total' => $line['line_total'],
                ]);

                $product->current_stock = Quantity::sub((string) $product->current_stock, $line['base_quantity']);
                $product->save();

                $shop->stockMovements()->create([
                    'product_id' => $product->id,
                    'movement_type' => StockMovement::TYPE_PURCHASE_RETURN,
                    'quantity' => $line['quantity'],
                    'unit_name_snapshot' => $line['purchase_line']->unit_name_snapshot,
                    'base_quantity' => Quantity::round(bcsub('0', $line['base_quantity'], 8)),
                    'movement_date' => $validated['return_date'],
                    'reference_type' => 'PurchaseReturn',
                    'reference_id' => $return->id,
                    'reference_label' => $return->reference,
                ]);
            }

            return $return->refresh();
        });
    }
}
