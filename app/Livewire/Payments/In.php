<?php

namespace App\Livewire\Payments;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class In extends Component
{
    public function render()
    {
        return view('livewire.payments.in');
    }
}