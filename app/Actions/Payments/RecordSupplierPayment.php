<?php

namespace App\Actions\Payments;

use App\Actions\Products\ValidationException;
use App\Models\Purchase;
use App\Models\Shop;
use App\Models\SupplierPayment;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RecordSupplierPayment
{
    /**
     * @param  array{supplier_id: int, amount: string, payment_method_id: int, payment_date: string, note?: string|null, allocations: array<int, array{purchase_id: int, amount: string}>}  $data
     */
    public function handle(Shop $shop, array $data): SupplierPayment
    {
        $validated = Validator::make($data, [
            'supplier_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method_id' => ['required', 'integer'],
            'payment_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*.purchase_id' => ['required', 'integer'],
            'allocations.*.amount' => ['required', 'numeric', 'gt:0'],
        ])->validate();

        $supplier = $shop->suppliers()->findOrFail($validated['supplier_id']);
        $method = $shop->paymentMethods()->findOrFail($validated['payment_method_id']);

        $amount = Money::round((string) $validated['amount']);

        return DB::transaction(function () use ($shop, $supplier, $method, $validated, $amount) {
            $purchaseIds = collect($validated['allocations'])->pluck('purchase_id')->sort()->values();

            $purchases = Purchase::where('shop_id', $shop->id)
                ->where('supplier_id', $supplier->id)
                ->whereIn('id', $purchaseIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($purchases->count() !== $purchaseIds->unique()->count()) {
                throw ValidationException::withMessages([
                    'allocations' => 'One or more purchases are not available for allocation.',
                ]);
            }

            $available = [];
            $totalAvailable = '0.00';
            foreach ($purchases as $purchase) {
                $remaining = $purchase->currentOutstanding();
                if (Money::cmp($remaining, '0') <= 0) {
                    throw ValidationException::withMessages([
                        'allocations' => "Purchase {$purchase->reference} has no outstanding balance.",
                    ]);
                }
                $available[$purchase->id] = $remaining;
                $totalAvailable = Money::add($totalAvailable, $remaining);
            }

            if (Money::cmp($amount, $totalAvailable) > 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the supplier outstanding balance of NPR '.number_format($totalAvailable, 2).'.',
                ]);
            }

            $allocatedTotal = '0.00';
            foreach ($validated['allocations'] as $allocation) {
                $alloc = Money::round((string) $allocation['amount']);
                if (Money::cmp($alloc, $available[$allocation['purchase_id']]) > 0) {
                    $purchase = $purchases[$allocation['purchase_id']];
                    throw ValidationException::withMessages([
                        'allocations' => "Allocation exceeds the outstanding of purchase {$purchase->reference}.",
                    ]);
                }
                $allocatedTotal = Money::add($allocatedTotal, $alloc);
            }

            if (Money::cmp($allocatedTotal, $amount) !== 0) {
                throw ValidationException::withMessages([
                    'allocations' => 'Allocation total must equal the payment amount.',
                ]);
            }

            $payment = $shop->supplierPayments()->create([
                'supplier_id' => $supplier->id,
                'reference' => 'TEMP',
                'payment_method_id' => $method->id,
                'payment_method_name_snapshot' => $method->name,
                'amount' => $amount,
                'payment_date' => $validated['payment_date'],
                'note' => $validated['note'] ?? null,
            ]);
            $payment->reference = 'SPAY-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
            $payment->save();

            foreach ($validated['allocations'] as $allocation) {
                $payment->allocations()->create([
                    'purchase_id' => $allocation['purchase_id'],
                    'amount' => Money::round((string) $allocation['amount']),
                ]);
            }

            return $payment->refresh();
        });
    }

    /**
     * Default FIFO allocation: oldest outstanding purchases first.
     *
     * @return array<int, array{purchase_id: int, amount: string}>
     */
    public static function fifoFor(Shop $shop, int $supplierId, string $amount): array
    {
        $remaining = Money::round($amount);
        $allocations = [];

        $purchases = Purchase::where('shop_id', $shop->id)
            ->where('supplier_id', $supplierId)
            ->where('outstanding_amount', '>', 0)
            ->orderBy('purchase_date')
            ->orderBy('id')
            ->get();

        foreach ($purchases as $purchase) {
            if (Money::cmp($remaining, '0') <= 0) {
                break;
            }
            $outstanding = $purchase->currentOutstanding();
            if (Money::cmp($outstanding, '0') <= 0) {
                continue;
            }
            $take = Money::cmp($remaining, $outstanding) >= 0 ? $outstanding : $remaining;
            $allocations[] = ['purchase_id' => $purchase->id, 'amount' => $take];
            $remaining = Money::sub($remaining, $take);
        }

        return $allocations;
    }
}
