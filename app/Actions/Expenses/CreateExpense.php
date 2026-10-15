<?php

namespace App\Actions\Expenses;

use App\Models\Expense;
use App\Models\Shop;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreateExpense
{
    /**
     * @param  array{expense_category_id: int, payment_method_id: int, amount: string, expense_date: string, note?: string|null}  $data
     */
    public function handle(Shop $shop, array $data): Expense
    {
        $validated = Validator::make($data, [
            'expense_category_id' => ['required', 'integer'],
            'payment_method_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'expense_date' => ['required', 'date'],
            'note' => ['nullable', 'string'],
        ])->validate();

        $category = $shop->expenseCategories()->findOrFail($validated['expense_category_id']);
        $method = $shop->paymentMethods()->findOrFail($validated['payment_method_id']);

        return DB::transaction(function () use ($shop, $validated, $category, $method) {
            return $shop->expenses()->create([
                'expense_category_id' => $category->id,
                'payment_method_id' => $method->id,
                'expense_category_name_snapshot' => $category->name,
                'payment_method_name_snapshot' => $method->name,
                'amount' => Money::round((string) $validated['amount']),
                'expense_date' => $validated['expense_date'],
                'note' => $validated['note'] ?? null,
            ]);
        });
    }
}
