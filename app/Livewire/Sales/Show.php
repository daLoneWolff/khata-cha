<?php

namespace App\Livewire\Sales;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public int $saleId;

    public function mount($id)
    {
        $this->saleId = (int) $id;
    }

    public function render()
    {
        $sale = auth()->user()->shop->sales()
            ->with(['customer', 'lines', 'payments', 'customerPaymentAllocations.payment', 'saleReturns.refund'])
            ->findOrFail($this->saleId);

        return view('livewire.sales.show', [
            'sale' => $sale,
        ]);
    }
}
