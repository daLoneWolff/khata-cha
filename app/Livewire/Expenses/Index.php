<?php

namespace App\Livewire\Expenses;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $from = '';

    public string $to = '';

    public $category_id = '';

    public $method_id = '';

    public function render()
    {
        $shop = auth()->user()->shop;

        $expenses = $shop->expenses()
            ->when($this->from !== '', fn ($query) => $query->whereDate('expense_date', '>=', $this->from))
            ->when($this->to !== '', fn ($query) => $query->whereDate('expense_date', '<=', $this->to))
            ->when($this->category_id !== '', fn ($query) => $query->where('expense_category_id', $this->category_id))
            ->when($this->method_id !== '', fn ($query) => $query->where('payment_method_id', $this->method_id))
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        return view('livewire.expenses.index', [
            'expenses' => $expenses,
            'total' => $expenses->sum('amount'),
            'categories' => $shop->expenseCategories()->orderBy('name')->get(),
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
