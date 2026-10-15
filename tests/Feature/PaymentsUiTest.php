<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Sales\CreateSale;
use App\Actions\Shops\CreateShop;
use App\Livewire\Customers\Index as CustomerIndex;
use App\Livewire\Customers\RecordPayment as CustomerSettle;
use App\Livewire\Sales\Show as SaleShow;
use App\Livewire\Payments\In as PaymentIn;
use App\Livewire\Suppliers\Index as SupplierIndex;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PaymentsUiTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function makeProduct(Shop $shop): Product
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
            'opening_stock' => '100',
            'opening_unit_id' => $box->id,
        ]);
    }

    public function test_settle_screen_saves_fifo_payment(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        Livewire::test(CustomerSettle::class, ['id' => $customer->id])
            ->assertSee('4,800.00')
            ->set('amount', '3000')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('customers.show', ['id' => $customer->id]));

        $this->assertDatabaseHas('customer_payments', ['shop_id' => $shop->id, 'amount' => '3000.00']);
        $this->assertDatabaseHas('customer_payment_allocations', ['amount' => '3000.00']);
    }

    public function test_settle_screen_rejects_overpayment(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        Livewire::test(CustomerSettle::class, ['id' => $customer->id])
            ->set('amount', '9999')
            ->call('save')
            ->assertHasErrors();

        $this->assertDatabaseCount('customer_payments', 0);
    }

    public function test_payment_in_hub_lists_payments_and_dues(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        Livewire::test(CustomerSettle::class, ['id' => $customer->id])
            ->set('amount', '1000')
            ->call('save');

        Livewire::test(PaymentIn::class)
            ->assertSee('CPAY-')
            ->assertSee('Ramesh');
    }

    public function test_sale_status_evolves_while_history_stays_frozen(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        $sale = app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        $this->assertSame('unpaid', $sale->liveStatus());

        Livewire::test(CustomerSettle::class, ['id' => $customer->id])
            ->set('amount', '1000')
            ->call('save')
            ->assertHasNoErrors();

        $sale->refresh();
        $this->assertSame('unpaid', $sale->status);
        $this->assertSame('4800.00', (string) $sale->outstanding_amount);
        $this->assertSame('partially_paid', $sale->liveStatus());
        $this->assertSame('3800.00', $sale->currentOutstanding());

        Livewire::test(CustomerSettle::class, ['id' => $customer->id])
            ->set('amount', '3800')
            ->call('save')
            ->assertHasNoErrors();

        $sale->refresh();
        $this->assertSame('paid', $sale->liveStatus());
        $this->assertSame('0.00', $sale->currentOutstanding());

        Livewire::test(SaleShow::class, ['id' => $sale->id])
            ->assertSee('Paid')
            ->assertSee('Later payments and returns against this sale')
            ->assertSee('Current outstanding');
    }

    public function test_customer_with_history_cannot_be_deleted(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '1', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        Livewire::test(CustomerIndex::class)->call('destroy', $customer->id);

        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
    }

    public function test_supplier_with_history_cannot_be_deleted(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);

        app(\App\Actions\Purchases\CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '1', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [],
        ]);

        Livewire::test(SupplierIndex::class)->call('destroy', $supplier->id);

        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);
    }
}
