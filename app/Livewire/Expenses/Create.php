<?php

namespace App\Livewire\Expenses;

use App\Actions\Expenses\CreateExpense;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Create extends Component
{
    public $category_id = '';

    public string $amount = '';

    public $method_id = '';

    public string $expense_date = '';

    public string $note = '';

    public function mount()
    {
        $this->expense_date = today()->toDateString();
        $shop = auth()->user()->shop;
        $this->method_id = $shop->paymentMethods()->where('name', 'Cash')->first()?->id
            ?? $shop->paymentMethods()->first()?->id;
    }

    public function save(CreateExpense $createExpense)
    {
        $shop = auth()->user()->shop;

        try {
            $expense = $createExpense->handle($shop, [
                'expense_category_id' => $this->category_id !== '' ? (int) $this->category_id : null,
                'payment_method_id' => $this->method_id !== '' ? (int) $this->method_id : null,
                'amount' => $this->amount !== '' ? $this->amount : '0',
                'expense_date' => $this->expense_date,
                'note' => $this->note !== '' ? $this->note : null,
            ]);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $field => $messages) {
                foreach ((array) $messages as $message) {
                    $this->addError('form_'.$field, $message);
                }
            }

            return;
        }

        return $this->redirect(route('expenses.show', ['id' => $expense->id]));
    }

    public function render()
    {
        $shop = auth()->user()->shop;

        return view('livewire.expenses.create', [
            'categories' => $shop->expenseCategories()->orderBy('name')->get(),
            'methods' => $shop->paymentMethods()->orderBy('name')->get(),
        ]);
    }
}
