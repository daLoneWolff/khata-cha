<?php

namespace App\Livewire\Sales\Returns;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function render()
    {
        $returns = auth()->user()->shop->saleReturns()
            ->with(['sale.customer', 'lines'])
            ->orderByDesc('return_date')
            ->orderByDesc('id')
            ->get();

        return view('livewire.sales.returns.index', [
            'returns' => $returns,
        ]);
    }
}
