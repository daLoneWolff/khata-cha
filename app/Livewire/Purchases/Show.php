<?php

namespace App\Livewire\Purchases;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public int $purchaseId;

    public function mount($id)
    {
        $this->purchaseId = (int) $id;
    }

    public function render()
    {
        $purchase = auth()->user()->shop->purchases()
            ->with(['supplier', 'lines', 'payments', 'supplierPaymentAllocations.payment', 'purchaseReturns.refund'])
            ->findOrFail($this->purchaseId);

        return view('livewire.purchases.show', [
            'purchase' => $purchase,
        ]);
    }
}
