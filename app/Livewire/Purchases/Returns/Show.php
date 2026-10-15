<?php

namespace App\Livewire\Purchases\Returns;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public int $returnId;

    public function mount($id)
    {
        $this->returnId = (int) $id;
    }

    public function render()
    {
        $return = auth()->user()->shop->purchaseReturns()
            ->with(['purchase.supplier', 'lines'])
            ->findOrFail($this->returnId);

        return view('livewire.purchases.returns.show', [
            'return' => $return,
        ]);
    }
}
