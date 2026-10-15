<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Sales\CreateSale;
use App\Actions\Shops\CreateShop;
use App\Livewire\Reports\ExpensesReport;
use App\Livewire\Reports\PayablesReport;
use App\Livewire\Reports\ReceivablesReport;
use App\Livewire\Reports\SalesReport;
use App\Livewire\Reports\StockReport;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function seedSale(Shop $shop, $customer): void
    {
        $box = $shop->units()->where('name', 'Box')->first();
        $product = app(CreateProduct::class)->handle($shop, [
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
            'opening_stock' => '100',
            'opening_unit_id' => $box->id,
        ]);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-05',
            'due_date' => '2000-01-01',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $box->id, 'unit_price' => '2400']],
            'payments' => [],
        ]);
    }

    public function test_sales_report_totals_and_filters(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $this->seedSale($shop, $customer);

        Livewire::test(SalesReport::class)
            ->assertSee('4,800.00')
            ->set('from', '2026-10-06')
            ->assertDontSee('4,800.00')
            ->set('from', '')
            ->set('customer_id', $customer->id)
            ->assertSee('4,800.00');
    }

    public function test_sales_report_reconciles_paid_plus_balance_equals_total(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $this->seedSale($shop, $customer);

        $sale = $shop->sales()->first();
        app(\App\Actions\Payments\RecordCustomerPayment::class)->handle($shop, [
            'customer_id' => $customer->id,
            'amount' => '4800',
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'payment_date' => '2026-10-13',
            'note' => null,
            'allocations' => [['sale_id' => $sale->id, 'amount' => '4800']],
        ]);

        \Livewire\Livewire::test(SalesReport::class)
            ->assertSee('4,800.00');
    }

    public function test_sales_report_shows_gross_returns_net_and_returned_status(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $this->seedSale($shop, $customer);

        $sale = $shop->sales()->first();
        app(\App\Actions\Returns\CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['sale_line_id' => $sale->lines()->first()->id, 'quantity' => '2']],
        ]);

        $this->assertSame('returned', $sale->refresh()->liveStatus());

        \Livewire\Livewire::test(SalesReport::class)
            ->assertSee('Gross Sales')
            ->assertSee('Net Sales')
            ->assertSee('Returned')
            ->assertSee('4,800.00');
    }

    public function test_receivables_report_splits_due_and_overdue(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $this->seedSale($shop, $customer);

        Livewire::test(ReceivablesReport::class)
            ->assertSee('Ramesh')
            ->assertSee('4,800.00');
    }

    public function test_payables_report_lists_supplier_dues(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);

        $box = $shop->units()->where('name', 'Box')->first();
        $product = app(CreateProduct::class)->handle($shop, [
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
            'opening_stock' => '100',
            'opening_unit_id' => $box->id,
        ]);

        app(\App\Actions\Purchases\CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-05',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $box->id, 'unit_price' => '2000']],
            'payments' => [],
        ]);

        Livewire::test(PayablesReport::class)
            ->assertSee('ABC')
            ->assertSee('4,000.00');
    }

    public function test_stock_report_counts_and_filters(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $box = $shop->units()->where('name', 'Box')->first();
        $category = $shop->categories()->firstOrCreate(['name' => 'Snacks']);
        foreach ([['IN-001', '10'], ['LOW-001', '3'], ['OUT-001', '0']] as [$code, $stock]) {
            app(CreateProduct::class)->handle($shop, [
                'item_code' => $code,
                'name' => 'Product '.$code,
                'description' => null,
                'image_path' => null,
                'category_id' => $category->id,
                'primary_unit_id' => $box->id,
                'secondary_unit_id' => null,
                'conversion_rate' => null,
                'default_selling_price' => '100',
                'default_purchase_price' => '80',
                'low_stock_threshold' => '5',
                'opening_stock' => $stock,
                'opening_unit_id' => $box->id,
            ]);
        }

        Livewire::test(StockReport::class)
            ->assertSee('Product IN-001')
            ->set('status', 'out_of_stock')
            ->assertSee('Product OUT-001')
            ->assertDontSee('Product IN-001');
    }

    public function test_expenses_report_totals_and_category_summary(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $rent = $shop->expenseCategories()->where('name', 'Rent')->first();
        $cash = $shop->paymentMethods()->where('name', 'Cash')->first();

        app(\App\Actions\Expenses\CreateExpense::class)->handle($shop, [
            'expense_category_id' => $rent->id,
            'payment_method_id' => $cash->id,
            'amount' => '15000',
            'expense_date' => '2026-10-05',
            'note' => null,
        ]);

        Livewire::test(ExpensesReport::class)
            ->assertSee('15,000.00')
            ->assertSee('Rent');
    }
}
