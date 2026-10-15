<?php

namespace App\Livewire\Customers;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public int $customerId;

    public function mount($id)
    {
        $this->customerId = (int) $id;
    }

    public function render()
    {
        $customer = auth()->user()->shop->customers()->findOrFail($this->customerId);

        $sales = $customer->sales()
            ->with(['customerPaymentAllocations', 'saleReturns.refund'])
            ->orderByDesc('sale_date')
            ->orderByDesc('id')
            ->get();

        $outstanding = '0.00';
        $paidToDate = '0.00';
        $grossSales = '0.00';
        $returnsTotal = '0.00';
        foreach ($sales as $sale) {
            $outstanding = \App\Support\Money::add($outstanding, $sale->currentOutstanding());
            $paidToDate = \App\Support\Money::add($paidToDate, $sale->paidToDate());
            $grossSales = \App\Support\Money::add($grossSales, (string) $sale->total);
            $returnsTotal = \App\Support\Money::add($returnsTotal, $sale->returnsTotal());
        }

        $today = today()->toDateString();
        $hasOverdue = $sales->contains(fn ($sale) => \App\Support\Money::cmp($sale->currentOutstanding(), '0') > 0
            && $sale->due_date && $sale->due_date->toDateString() < $today);

        return view('livewire.customers.show', [
            'customer' => $customer,
            'sales' => $sales,
            'grossSales' => $grossSales,
            'returnsTotal' => $returnsTotal,
            'netSales' => \App\Support\Money::sub($grossSales, $returnsTotal),
            'totalPaid' => $paidToDate,
            'outstanding' => $outstanding,
            'hasOverdue' => $hasOverdue,
        ]);
    }
}
