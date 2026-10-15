<?php

namespace App\Livewire\Suppliers;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public int $supplierId;

    public function mount($id)
    {
        $this->supplierId = (int) $id;
    }

    public function render()
    {
        $supplier = auth()->user()->shop->suppliers()->findOrFail($this->supplierId);

        $purchases = $supplier->purchases()
            ->with(['supplierPaymentAllocations', 'purchaseReturns.refund'])
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->get();

        $outstanding = '0.00';
        $paidToDate = '0.00';
        $grossPurchases = '0.00';
        $returnsTotal = '0.00';
        foreach ($purchases as $purchase) {
            $outstanding = \App\Support\Money::add($outstanding, $purchase->currentOutstanding());
            $paidToDate = \App\Support\Money::add($paidToDate, $purchase->paidToDate());
            $grossPurchases = \App\Support\Money::add($grossPurchases, (string) $purchase->total);
            $returnsTotal = \App\Support\Money::add($returnsTotal, $purchase->returnsTotal());
        }

        $today = today()->toDateString();
        $hasOverdue = $purchases->contains(fn ($purchase) => \App\Support\Money::cmp($purchase->currentOutstanding(), '0') > 0
            && $purchase->due_date && $purchase->due_date->toDateString() < $today);

        return view('livewire.suppliers.show', [
            'supplier' => $supplier,
            'purchases' => $purchases,
            'grossPurchases' => $grossPurchases,
            'returnsTotal' => $returnsTotal,
            'netPurchases' => \App\Support\Money::sub($grossPurchases, $returnsTotal),
            'totalPaid' => $paidToDate,
            'outstanding' => $outstanding,
            'hasOverdue' => $hasOverdue,
        ]);
    }
}
