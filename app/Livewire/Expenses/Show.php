<?php

namespace App\Livewire\Expenses;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Show extends Component
{
    public $expense = [];

    public function mount($id = null)
    {
        $expenses = [
            'EXP-001' => ['ref' => 'EXP-001', 'date' => '1 Oct 2026', 'category' => 'Rent', 'amount' => 'NPR 15,000.00', 'method' => 'Bank', 'note' => 'October shop rent'],
            'EXP-002' => ['ref' => 'EXP-002', 'date' => '2 Oct 2026', 'category' => 'Electricity', 'amount' => 'NPR 4,500.00', 'method' => 'Cash', 'note' => 'Monthly electricity bill'],
            'EXP-003' => ['ref' => 'EXP-003', 'date' => '3 Oct 2026', 'category' => 'Transportation', 'amount' => 'NPR 1,200.00', 'method' => 'Cash', 'note' => 'Stock pickup from Kalimati'],
            'EXP-004' => ['ref' => 'EXP-004', 'date' => '4 Oct 2026', 'category' => 'Salary/Wages', 'amount' => 'NPR 8,000.00', 'method' => 'Bank', 'note' => 'Staff salary'],
            'EXP-005' => ['ref' => 'EXP-005', 'date' => '5 Oct 2026', 'category' => 'Internet/Phone', 'amount' => 'NPR 1,500.00', 'method' => 'Bank', 'note' => 'WiFi + phone bill'],
        ];

        $this->expense = $expenses[$id] ?? $expenses['EXP-001'];
    }

    public function render()
    {
        return view('livewire.expenses.show');
    }
}