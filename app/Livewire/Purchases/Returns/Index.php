<?php

namespace App\Livewire\Purchases\Returns;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function render()
    {
        $returns = auth()->user()->shop->purchaseReturns()
            ->with(['purchase.supplier', 'lines'])
            ->orderByDesc('return_date')
            ->orderByDesc('id')
            ->get();

        return view('livewire.purchases.returns.index', [
            'returns' => $returns,
        ]);
    }
}
