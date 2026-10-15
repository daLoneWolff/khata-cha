<?php

namespace App\Livewire\Expenses;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Show extends Component
{
    public int $expenseId;

    public function mount($id)
    {
        $this->expenseId = (int) $id;
    }

    public function render()
    {
        $expense = auth()->user()->shop->expenses()->findOrFail($this->expenseId);

        return view('livewire.expenses.show', [
            'expense' => $expense,
        ]);
    }
}
