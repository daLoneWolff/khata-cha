<?php

namespace Tests\Feature;

use App\Actions\Expenses\CreateExpense;
use App\Actions\Shops\CreateShop;
use App\Livewire\Expenses\Create as ExpenseCreate;
use App\Livewire\Expenses\Index as ExpenseIndex;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ExpensesTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    public function test_create_expense_with_snapshots(): void
    {
        $shop = $this->makeShop();
        $category = $shop->expenseCategories()->where('name', 'Electricity')->first();
        $method = $shop->paymentMethods()->where('name', 'Cash')->first();

        $expense = app(CreateExpense::class)->handle($shop, [
            'expense_category_id' => $category->id,
            'payment_method_id' => $method->id,
            'amount' => '4500',
            'expense_date' => '2026-10-13',
            'note' => 'Monthly bill',
        ]);

        $this->assertSame('4500.00', (string) $expense->amount);
        $this->assertSame('Electricity', $expense->expense_category_name_snapshot);
        $this->assertSame('Cash', $expense->payment_method_name_snapshot);

        $category->update(['name' => 'Power']);
        $this->assertSame('Electricity', $expense->refresh()->expense_category_name_snapshot);
    }

    public function test_zero_or_negative_amount_rejected(): void
    {
        $shop = $this->makeShop();

        foreach (['0', '-50'] as $amount) {
            try {
                app(CreateExpense::class)->handle($shop, [
                    'expense_category_id' => $shop->expenseCategories()->first()->id,
                    'payment_method_id' => $shop->paymentMethods()->first()->id,
                    'amount' => $amount,
                    'expense_date' => '2026-10-13',
                    'note' => null,
                ]);
                $this->fail("Amount {$amount} should have been rejected.");
            } catch (\Illuminate\Validation\ValidationException $e) {
            }
        }

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_expense_screens_use_real_data_and_filters(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $rent = $shop->expenseCategories()->where('name', 'Rent')->first();
        $cash = $shop->paymentMethods()->where('name', 'Cash')->first();

        Livewire::test(ExpenseCreate::class)
            ->set('category_id', $rent->id)
            ->set('amount', '15000')
            ->set('method_id', $cash->id)
            ->set('expense_date', '2026-10-01')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        Livewire::test(ExpenseIndex::class)
            ->assertSee('Rent')
            ->assertSee('15,000.00')
            ->set('from', '2026-10-05')
            ->assertDontSee('15,000.00');
    }

    public function test_expenses_are_isolated_per_shop(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $shopA->expenses()->create([
            'expense_category_id' => $shopA->expenseCategories()->first()->id,
            'payment_method_id' => $shopA->paymentMethods()->first()->id,
            'expense_category_name_snapshot' => 'Rent',
            'payment_method_name_snapshot' => 'Cash',
            'amount' => '100',
            'expense_date' => '2026-10-13',
        ]);
        $shopB->expenses()->create([
            'expense_category_id' => $shopB->expenseCategories()->first()->id,
            'payment_method_id' => $shopB->paymentMethods()->first()->id,
            'expense_category_name_snapshot' => 'Secret',
            'payment_method_name_snapshot' => 'Cash',
            'amount' => '999',
            'expense_date' => '2026-10-13',
        ]);

        Livewire::test(ExpenseIndex::class)
            ->assertSee('Rent')
            ->assertDontSee('Secret');
    }
}
