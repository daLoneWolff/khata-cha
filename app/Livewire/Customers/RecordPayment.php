<?php

namespace App\Livewire\Customers;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class RecordPayment extends Component
{
    public function render()
    {
        return view('livewire.customers.record-payment');
    }
}