<?php

namespace Tests\Feature;

use App\Actions\Shops\CreateShop;
use App\Livewire\Logs\Index as LogsIndex;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LogsTest extends TestCase
{
    use RefreshDatabase;

    public function test_logs_lists_all_transaction_types_with_filters(): void
    {
        $user = User::factory()->create(['email' => 'ram@example.com']);
        $shop = app(CreateShop::class)->handle($user, 'ABC Kirana Store');
        $this->actingAs($user);

        $shop->sales()->create([
            'reference' => 'SALE-000001',
            'sale_date' => '2026-10-13',
            'subtotal' => '100',
            'total' => '100',
            'paid_amount' => '100',
            'outstanding_amount' => '0',
            'status' => 'paid',
        ]);
        $shop->expenses()->create([
            'expense_category_id' => $shop->expenseCategories()->first()->id,
            'payment_method_id' => $shop->paymentMethods()->first()->id,
            'expense_category_name_snapshot' => 'Rent',
            'payment_method_name_snapshot' => 'Cash',
            'amount' => '50',
            'expense_date' => '2026-10-13',
        ]);

        Livewire::test(LogsIndex::class)
            ->assertSee('SALE-000001')
            ->assertSee('Rent')
            ->set('type', 'Expense')
            ->assertSee('Rent')
            ->assertDontSee('SALE-000001')
            ->set('type', '')
            ->set('from', '2026-10-14')
            ->assertDontSee('SALE-000001');
    }

    public function test_logs_are_isolated_per_shop(): void
    {
        $user = User::factory()->create(['email' => 'ram@example.com']);
        $shop = app(CreateShop::class)->handle($user, 'ABC Kirana Store');
        $this->actingAs($user);

        $otherUser = User::factory()->create(['email' => 'other@example.com']);
        $otherShop = app(CreateShop::class)->handle($otherUser, 'Other Store');
        $otherShop->sales()->create([
            'reference' => 'SALE-999999',
            'sale_date' => '2026-10-13',
            'subtotal' => '100',
            'total' => '100',
            'paid_amount' => '100',
            'outstanding_amount' => '0',
            'status' => 'paid',
        ]);

        Livewire::test(LogsIndex::class)->assertDontSee('SALE-999999');
    }
}
