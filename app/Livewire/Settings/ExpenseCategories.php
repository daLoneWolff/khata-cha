<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ExpenseCategories extends Component
{
    public function render()
    {
        return view('livewire.settings.expense-categories');
    }
}