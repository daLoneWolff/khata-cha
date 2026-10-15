<?php

namespace App\Livewire\Logs;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $type = '';

    public string $from = '';

    public string $to = '';

    private function transactions(int $limit = 200): array
    {
        $shop = auth()->user()->shop;
        $items = [];

        foreach ($shop->sales()->with('customer')->orderByDesc('sale_date')->orderByDesc('id')->limit(50)->get() as $sale) {
            $items[] = [
                'type' => 'Sale',
                'ref' => $sale->reference,
                'party' => $sale->customer?->name ?? 'Walk-in',
                'amount' => (string) $sale->total,
                'negative' => false,
                'date' => $sale->sale_date->toDateString(),
                'time' => $sale->sale_date->format('H:i'),
                'sort' => $sale->sale_date->toDateString().' '.$sale->id,
                'url' => route('sales.show', ['id' => $sale->id]),
            ];
        }

        foreach ($shop->purchases()->with('supplier')->orderByDesc('purchase_date')->orderByDesc('id')->limit(50)->get() as $purchase) {
            $items[] = [
                'type' => 'Purchase',
                'ref' => $purchase->reference,
                'party' => $purchase->supplier->name,
                'amount' => (string) $purchase->total,
                'negative' => true,
                'date' => $purchase->purchase_date->toDateString(),
                'time' => $purchase->purchase_date->format('H:i'),
                'sort' => $purchase->purchase_date->toDateString().' '.$purchase->id,
                'url' => route('purchases.show', ['id' => $purchase->id]),
            ];
        }

        foreach ($shop->customerPayments()->with('customer')->orderByDesc('payment_date')->orderByDesc('id')->limit(50)->get() as $payment) {
            $items[] = [
                'type' => 'Customer Payment',
                'ref' => $payment->reference,
                'party' => $payment->customer->name,
                'amount' => (string) $payment->amount,
                'negative' => false,
                'date' => $payment->payment_date->toDateString(),
                'time' => $payment->payment_date->format('H:i'),
                'sort' => $payment->payment_date->toDateString().' '.$payment->id,
                'url' => route('payments.in'),
            ];
        }

        foreach ($shop->supplierPayments()->with('supplier')->orderByDesc('payment_date')->orderByDesc('id')->limit(50)->get() as $payment) {
            $items[] = [
                'type' => 'Supplier Payment',
                'ref' => $payment->reference,
                'party' => $payment->supplier->name,
                'amount' => (string) $payment->amount,
                'negative' => true,
                'date' => $payment->payment_date->toDateString(),
                'time' => $payment->payment_date->format('H:i'),
                'sort' => $payment->payment_date->toDateString().' '.$payment->id,
                'url' => route('payments.out'),
            ];
        }

        foreach ($shop->expenses()->orderByDesc('expense_date')->orderByDesc('id')->limit(50)->get() as $expense) {
            $items[] = [
                'type' => 'Expense',
                'ref' => $expense->expense_category_name_snapshot,
                'party' => $expense->payment_method_name_snapshot,
                'amount' => (string) $expense->amount,
                'negative' => true,
                'date' => $expense->expense_date->toDateString(),
                'time' => $expense->expense_date->format('H:i'),
                'sort' => $expense->expense_date->toDateString().' '.$expense->id,
                'url' => route('expenses.show', ['id' => $expense->id]),
            ];
        }

        foreach ($shop->saleReturns()->orderByDesc('return_date')->orderByDesc('id')->limit(25)->get() as $return) {
            $items[] = [
                'type' => 'Sales Return',
                'ref' => $return->reference,
                'party' => $return->sale->reference,
                'amount' => (string) $return->total,
                'negative' => true,
                'date' => $return->return_date->toDateString(),
                'time' => $return->return_date->format('H:i'),
                'sort' => $return->return_date->toDateString().' '.$return->id,
                'url' => route('sales.returns.show', ['id' => $return->id]),
            ];
        }

        foreach ($shop->purchaseReturns()->orderByDesc('return_date')->orderByDesc('id')->limit(25)->get() as $return) {
            $items[] = [
                'type' => 'Purchase Return',
                'ref' => $return->reference,
                'party' => $return->purchase->reference,
                'amount' => (string) $return->total,
                'negative' => false,
                'date' => $return->return_date->toDateString(),
                'time' => $return->return_date->format('H:i'),
                'sort' => $return->return_date->toDateString().' '.$return->id,
                'url' => route('purchases.returns.show', ['id' => $return->id]),
            ];
        }

        usort($items, fn ($a, $b) => strcmp($b['sort'], $a['sort']));

        $items = array_slice($items, 0, $limit);

        if ($this->type !== '') {
            $items = array_values(array_filter($items, fn ($item) => $item['type'] === $this->type));
        }
        if ($this->from !== '') {
            $items = array_values(array_filter($items, fn ($item) => $item['date'] >= $this->from));
        }
        if ($this->to !== '') {
            $items = array_values(array_filter($items, fn ($item) => $item['date'] <= $this->to));
        }

        return $items;
    }

    public function render()
    {
        return view('livewire.logs.index', [
            'items' => $this->transactions(),
            'types' => ['Sale', 'Purchase', 'Customer Payment', 'Supplier Payment', 'Expense', 'Sales Return', 'Purchase Return'],
        ]);
    }
}
