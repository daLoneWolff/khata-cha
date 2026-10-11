<?php

namespace App\Livewire\Expenses;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.expenses.index');
    }
}