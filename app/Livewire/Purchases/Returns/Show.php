<?php

namespace App\Livewire\Purchases\Returns;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Show extends Component
{
    public function render()
    {
        return view('livewire.purchases.returns.show');
    }
}