<?php

namespace App\Livewire\Reports;

use App\Support\Money;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ExpensesReport extends Component
{
    public string $from = '';

    public string $to = '';

    public $category_id = '';

    public $method_id = '';

    private function baseQuery()
    {
        $shop = auth()->user()->shop;

        return $shop->expenses()
            ->when($this->from !== '', fn ($q) => $q->whereDate('expense_date', '>=', $this->from))
            ->when($this->to !== '', fn ($q) => $q->whereDate('expense_date', '<=', $this->to))
            ->when($this->category_id !== '', fn ($q) => $q->where('expense_category_id', $this->category_id))
            ->when($this->method_id !== '', fn ($q) => $q->where('payment_method_id', $this->method_id));
    }

    public function render()
    {
        $expenses = $this->baseQuery()->orderByDesc('expense_date')->orderByDesc('id')->get();

        $total = '0.00';
        $byCategory = [];
        foreach ($expenses as $expense) {
            $total = Money::add($total, (string) $expense->amount);
            $name = $expense->expense_category_name_snapshot;
            $byCategory[$name] = Money::add($byCategory[$name] ?? '0.00', (string) $expense->amount);
        }
        arsort($byCategory);

        $shop = auth()->user()->shop;

        return view('livewire.reports.expenses-report', [
            'expenses' => $expenses,
            'total' => $total,
            'byCategory' => $byCategory,
            'categories' => $shop->expenseCategories()->orderBy('name')->get(),
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
