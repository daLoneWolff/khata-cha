<?php

namespace App\Livewire\Customers;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Edit extends Component
{
    public function render()
    {
        return view('livewire.customers.edit');
    }
}