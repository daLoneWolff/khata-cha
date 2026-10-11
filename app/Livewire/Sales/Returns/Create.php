<?php

namespace App\Livewire\Sales\Returns;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Create extends Component
{
    public function render()
    {
        return view('livewire.sales.returns.create');
    }
}