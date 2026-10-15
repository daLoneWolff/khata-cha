<?php

namespace App\Livewire\Reports;

use App\Support\Money;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PurchasesReport extends Component
{
    public string $from = '';

    public string $to = '';

    public $supplier_id = '';

    public string $status = '';

    private function baseQuery()
    {
        $shop = auth()->user()->shop;

        return $shop->purchases()
            ->with(['supplier', 'supplierPaymentAllocations', 'purchaseReturns', 'purchaseReturns.refund'])
            ->when($this->from !== '', fn ($q) => $q->whereDate('purchase_date', '>=', $this->from))
            ->when($this->to !== '', fn ($q) => $q->whereDate('purchase_date', '<=', $this->to))
            ->when($this->supplier_id !== '', fn ($q) => $q->where('supplier_id', $this->supplier_id))
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status));
    }

    public function render()
    {
        $purchases = $this->baseQuery()->orderByDesc('purchase_date')->orderByDesc('id')->get();

        $gross = '0.00';
        $returns = '0.00';
        $paid = '0.00';
        $outstanding = '0.00';
        foreach ($purchases as $purchase) {
            $gross = Money::add($gross, (string) $purchase->total);
            $returns = Money::add($returns, $purchase->returnsTotal());
            $paid = Money::add($paid, $purchase->grossPaid());
            $outstanding = Money::add($outstanding, $purchase->currentOutstanding());
        }
        $net = Money::sub($gross, $returns);

        return view('livewire.reports.purchases-report', [
            'purchases' => $purchases,
            'gross' => $gross,
            'returns' => $returns,
            'net' => $net,
            'paid' => $paid,
            'outstanding' => $outstanding,
            'suppliers' => auth()->user()->shop->suppliers()->orderBy('name')->get(),
        ]);
    }
}
