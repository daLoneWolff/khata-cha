<?php

namespace App\Livewire\Suppliers;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class RecordPayment extends Component
{
    public function render()
    {
        return view('livewire.suppliers.record-payment');
    }
}