<?php

namespace App\Actions\Payments;

use App\Actions\Products\ValidationException;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\CustomerPayment;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RecordCustomerPayment
{
    /**
     * @param  array{customer_id: int, amount: string, payment_method_id: int, payment_date: string, note?: string|null, allocations: array<int, array{sale_id: int, amount: string}>}  $data
     */
    public function handle(Shop $shop, array $data): CustomerPayment
    {
        $validated = Validator::make($data, [
            'customer_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method_id' => ['required', 'integer'],
            'payment_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*.sale_id' => ['required', 'integer'],
            'allocations.*.amount' => ['required', 'numeric', 'gt:0'],
        ])->validate();

        $customer = $shop->customers()->findOrFail($validated['customer_id']);
        $method = $shop->paymentMethods()->findOrFail($validated['payment_method_id']);

        $amount = Money::round((string) $validated['amount']);

        return DB::transaction(function () use ($shop, $customer, $method, $validated, $amount) {
            $saleIds = collect($validated['allocations'])->pluck('sale_id')->sort()->values();

            $sales = Sale::where('shop_id', $shop->id)
                ->where('customer_id', $customer->id)
                ->whereIn('id', $saleIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($sales->count() !== $saleIds->unique()->count()) {
                throw ValidationException::withMessages([
                    'allocations' => 'One or more sales are not available for allocation.',
                ]);
            }

            $available = [];
            $totalAvailable = '0.00';
            foreach ($sales as $sale) {
                $remaining = $sale->currentOutstanding();
                if (Money::cmp($remaining, '0') <= 0) {
                    throw ValidationException::withMessages([
                        'allocations' => "Sale {$sale->reference} has no outstanding balance.",
                    ]);
                }
                $available[$sale->id] = $remaining;
                $totalAvailable = Money::add($totalAvailable, $remaining);
            }

            if (Money::cmp($amount, $totalAvailable) > 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the customer outstanding balance of NPR '.number_format($totalAvailable, 2).'.',
                ]);
            }

            $allocatedTotal = '0.00';
            foreach ($validated['allocations'] as $allocation) {
                $alloc = Money::round((string) $allocation['amount']);
                if (Money::cmp($alloc, $available[$allocation['sale_id']]) > 0) {
                    $sale = $sales[$allocation['sale_id']];
                    throw ValidationException::withMessages([
                        'allocations' => "Allocation exceeds the outstanding of sale {$sale->reference}.",
                    ]);
                }
                $allocatedTotal = Money::add($allocatedTotal, $alloc);
            }

            if (Money::cmp($allocatedTotal, $amount) !== 0) {
                throw ValidationException::withMessages([
                    'allocations' => 'Allocation total must equal the payment amount.',
                ]);
            }

            $payment = $shop->customerPayments()->create([
                'customer_id' => $customer->id,
                'reference' => 'TEMP',
                'payment_method_id' => $method->id,
                'payment_method_name_snapshot' => $method->name,
                'amount' => $amount,
                'payment_date' => $validated['payment_date'],
                'note' => $validated['note'] ?? null,
            ]);
            $payment->reference = 'CPAY-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
            $payment->save();

            foreach ($validated['allocations'] as $allocation) {
                $payment->allocations()->create([
                    'sale_id' => $allocation['sale_id'],
                    'amount' => Money::round((string) $allocation['amount']),
                ]);
            }

            return $payment->refresh();
        });
    }

    /**
     * Default FIFO allocation: oldest outstanding sales first.
     *
     * @return array<int, array{sale_id: int, amount: string}>
     */
    public static function fifoFor(Shop $shop, int $customerId, string $amount): array
    {
        $remaining = Money::round($amount);
        $allocations = [];

        $sales = Sale::where('shop_id', $shop->id)
            ->where('customer_id', $customerId)
            ->where('outstanding_amount', '>', 0)
            ->orderBy('sale_date')
            ->orderBy('id')
            ->get();

        foreach ($sales as $sale) {
            if (Money::cmp($remaining, '0') <= 0) {
                break;
            }
            $outstanding = $sale->currentOutstanding();
            if (Money::cmp($outstanding, '0') <= 0) {
                continue;
            }
            $take = Money::cmp($remaining, $outstanding) >= 0 ? $outstanding : $remaining;
            $allocations[] = ['sale_id' => $sale->id, 'amount' => $take];
            $remaining = Money::sub($remaining, $take);
        }

        return $allocations;
    }
}
