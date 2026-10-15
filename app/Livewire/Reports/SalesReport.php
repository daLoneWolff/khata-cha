<?php

namespace App\Livewire\Reports;

use App\Support\Money;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class SalesReport extends Component
{
    public string $from = '';

    public string $to = '';

    public $customer_id = '';

    public string $status = '';

    private function baseQuery()
    {
        $shop = auth()->user()->shop;

        return $shop->sales()
            ->with(['customer', 'customerPaymentAllocations', 'saleReturns', 'saleReturns.refund'])
            ->when($this->from !== '', fn ($q) => $q->whereDate('sale_date', '>=', $this->from))
            ->when($this->to !== '', fn ($q) => $q->whereDate('sale_date', '<=', $this->to))
            ->when($this->customer_id !== '' && $this->customer_id !== 'walk-in', fn ($q) => $q->where('customer_id', $this->customer_id))
            ->when($this->customer_id === 'walk-in', fn ($q) => $q->whereNull('customer_id'))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status));
    }

    public function render()
    {
        $sales = $this->baseQuery()->orderByDesc('sale_date')->orderByDesc('id')->get();

        $gross = '0.00';
        $returns = '0.00';
        $paid = '0.00';
        $outstanding = '0.00';
        foreach ($sales as $sale) {
            $gross = Money::add($gross, (string) $sale->total);
            $returns = Money::add($returns, $sale->returnsTotal());
            $paid = Money::add($paid, $sale->grossPaid());
            $outstanding = Money::add($outstanding, $sale->currentOutstanding());
        }
        $net = Money::sub($gross, $returns);

        return view('livewire.reports.sales-report', [
            'sales' => $sales,
            'gross' => $gross,
            'returns' => $returns,
            'net' => $net,
            'paid' => $paid,
            'outstanding' => $outstanding,
            'customers' => auth()->user()->shop->customers()->orderBy('name')->get(),
        ]);
    }
}
