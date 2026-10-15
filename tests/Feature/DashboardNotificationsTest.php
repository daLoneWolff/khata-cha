<?php

namespace Tests\Feature;

use App\Actions\Expenses\CreateExpense;
use App\Actions\Products\CreateProduct;
use App\Actions\Sales\CreateSale;
use App\Actions\Shops\CreateShop;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Notifications\Index as NotificationIndex;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Support\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email, 'name' => 'Ram Sharma']);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function makeProduct(Shop $shop, string $stock = '10'): Product
    {
        $box = $shop->units()->where('name', 'Box')->first();

        return app(CreateProduct::class)->handle($shop, [
            'item_code' => 'NOD-001',
            'name' => 'Noodles',
            'description' => null,
            'image_path' => null,
            'category_id' => $shop->categories()->firstOrCreate(['name' => 'Snacks'])->id,
            'primary_unit_id' => $box->id,
            'secondary_unit_id' => null,
            'conversion_rate' => null,
            'default_selling_price' => '2400',
            'default_purchase_price' => '2000',
            'low_stock_threshold' => '5',
            'opening_stock' => $stock,
            'opening_unit_id' => $box->id,
        ]);
    }

    public function test_dashboard_shows_real_user_shop_and_stats(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => today()->toDateString(),
            'due_date' => today()->addDay()->toDateString(),
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        Livewire::test(Dashboard::class)
            ->assertSee('Ram')
            ->assertDontSee('ABC Kirana Store')
            ->assertSee('4,800.00')
            ->assertSee('Balance :');
    }

    public function test_chart_plots_cash_revenue_and_cost(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);

        // Paid 2000 at completion, nothing else moves.
        app(CreateSale::class)->handle($shop, [
            'customer_id' => null,
            'sale_date' => today()->toDateString(),
            'due_date' => null,
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '1', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [[
                'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
                'amount' => '2000',
                'payment_date' => today()->toDateString(),
                'note' => null,
            ]],
        ]);

        app(CreateExpense::class)->handle($shop, [
            'expense_category_id' => $shop->expenseCategories()->first()->id,
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'amount' => '500',
            'expense_date' => today()->toDateString(),
            'note' => null,
        ]);

        $html = Livewire::test(Dashboard::class)->html();
        $this->assertStringContainsString('2000', $html);
    }

    public function test_notifications_sync_without_duplicates_and_resolve(): void
    {
        $shop = $this->makeShop();
        $user = $shop->user;
        $this->actingAs($user);
        $product = $this->makeProduct($shop, '0');

        NotificationService::syncFor($user);
        NotificationService::syncFor($user);

        $this->assertSame(1, $user->notifications()->whereNull('read_at')->count());

        Livewire::test(NotificationIndex::class)
            ->assertSee('Noodles')
            ->assertSee('out of stock')
            ->call('markAllRead');

        $this->assertSame(0, $user->notifications()->whereNull('read_at')->count());

        $product->current_stock = '20.0000';
        $product->save();
        NotificationService::syncFor($user);

        $this->assertSame(0, $user->notifications()->whereNull('read_at')->count());
    }

    public function test_resolved_condition_refires_when_it_returns(): void
    {
        $shop = $this->makeShop();
        $user = $shop->user;
        $product = $this->makeProduct($shop, '0');

        NotificationService::syncFor($user);
        $this->assertSame(1, $user->notifications()->whereNull('read_at')->count());

        $product->current_stock = '20.0000';
        $product->save();
        NotificationService::syncFor($user);
        $this->assertSame(0, $user->notifications()->count());

        $product->current_stock = '0.0000';
        $product->save();
        NotificationService::syncFor($user);
        $this->assertSame(1, $user->notifications()->whereNull('read_at')->count());
    }

    public function test_due_today_gets_its_own_category(): void
    {
        $shop = $this->makeShop();
        $user = $shop->user;
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => today()->toDateString(),
            'due_date' => today()->toDateString(),
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '1', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        NotificationService::syncFor($user);

        $notification = $user->notifications()->whereNull('read_at')->first();
        $this->assertNotNull($notification);
        $this->assertSame('CUSTOMER_DUE_TODAY', $notification->data['category']);
    }

    public function test_sync_command_cleans_old_read_alerts(): void
    {
        $shop = $this->makeShop();
        $user = $shop->user;
        $this->makeProduct($shop, '0');

        NotificationService::syncFor($user);
        $this->assertSame(1, $user->notifications()->count());

        $user->notifications()->update(['read_at' => now()->subDays(31)]);

        $this->artisan('notifications:sync')->assertSuccessful();

        $this->assertSame(0, $user->notifications()->count());
    }

    public function test_overdue_sale_creates_overdue_notification(): void
    {
        $shop = $this->makeShop();
        $user = $shop->user;
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2000-01-01',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '1', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        NotificationService::syncFor($user);

        $notification = $user->notifications()->whereNull('read_at')->first();
        $this->assertNotNull($notification);
        $this->assertSame('CUSTOMER_OVERDUE', $notification->data['category']);
    }
}
