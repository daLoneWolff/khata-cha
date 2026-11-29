<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Purchases\CreatePurchase;
use App\Actions\Returns\CreatePurchaseReturn;
use App\Actions\Returns\CreateSaleReturn;
use App\Actions\Sales\CreateSale;
use App\Actions\Shops\CreateShop;
use App\Livewire\Sales\Returns\Create as SaleReturnCreate;
use App\Livewire\Sales\Returns\Index as SaleReturnIndex;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class ReturnsTest extends TestCase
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

    public function test_sale_return_restocks_and_reduces_receivable(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        $sale = app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '4', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        $this->assertSame('96.0000', (string) $product->refresh()->current_stock);

        $return = app(CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['sale_line_id' => $sale->lines()->first()->id, 'quantity' => '1']],
        ]);

        $this->assertSame('RET-S-'.str_pad((string) $return->id, 6, '0', STR_PAD_LEFT), $return->reference);
        $this->assertSame('2400.00', (string) $return->total);
        $this->assertSame('97.0000', (string) $product->refresh()->current_stock);
        $this->assertSame('7200.00', $sale->refresh()->currentOutstanding());

        // Original history untouched.
        $this->assertSame('9600.00', (string) $sale->refresh()->total);
        $this->assertSame('9600.00', (string) $sale->refresh()->outstanding_amount);
    }

    public function test_paid_sale_return_creates_cash_refund(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);

        // Fully paid walk-in style sale: total == paid.
        $sale = app(CreateSale::class)->handle($shop, [
            'customer_id' => null,
            'sale_date' => '2026-10-01',
            'due_date' => null,
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [[
                'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
                'amount' => '4800',
                'payment_date' => '2026-10-01',
                'note' => null,
            ]],
        ]);

        $return = app(CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'refund_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'lines' => [['sale_line_id' => $sale->lines()->first()->id, 'quantity' => '1']],
        ]);

        $this->assertNotNull($return->refund);
        $this->assertSame('2400.00', (string) $return->refund->amount);
        $this->assertSame('REF-S-'.str_pad((string) $return->refund->id, 6, '0', STR_PAD_LEFT), $return->refund->reference);

        $sale->refresh();
        $this->assertSame('0.00', $sale->currentOutstanding());
        $this->assertSame('2400.00', $sale->paidToDate());
        $this->assertSame('paid', $sale->liveStatus());
    }

    public function test_partial_return_reduces_receivable_without_refund(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        $sale = app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '4', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        $return = app(CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['sale_line_id' => $sale->lines()->first()->id, 'quantity' => '1']],
        ]);

        $this->assertNull($return->refresh()->refund);
        $this->assertSame('7200.00', $sale->refresh()->currentOutstanding());
        $this->assertSame('0.00', $sale->paidToDate());
    }

    public function test_paid_purchase_return_creates_money_back_refund(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);

        $purchase = app(CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-01',
            'due_date' => null,
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '5', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [[
                'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
                'amount' => '10000',
                'payment_date' => '2026-10-01',
                'note' => null,
            ]],
        ]);

        $return = app(CreatePurchaseReturn::class)->handle($shop, [
            'purchase_id' => $purchase->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'refund_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'lines' => [['purchase_line_id' => $purchase->lines()->first()->id, 'quantity' => '2']],
        ]);

        $this->assertNotNull($return->refresh()->refund);
        $this->assertSame('4000.00', (string) $return->refund->amount);
        $this->assertSame('REF-P-'.str_pad((string) $return->refund->id, 6, '0', STR_PAD_LEFT), $return->refund->reference);

        $purchase->refresh();
        $this->assertSame('0.00', $purchase->currentOutstanding());
        $this->assertSame('6000.00', $purchase->paidToDate());
    }

    public function test_sale_return_cannot_exceed_sold_quantity(): void
    {
        $shop = $this->makeShop();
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

        app(CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['sale_line_id' => $sale->lines()->first()->id, 'quantity' => '2']],
        ]);

        $this->expectException(ValidationException::class);
        app(CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['sale_line_id' => $sale->lines()->first()->id, 'quantity' => '1']],
        ]);
    }

    public function test_sales_return_screen_creates_return(): void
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
            'lines' => [['product_id' => $product->id, 'quantity' => '4', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [],
        ]);
        $lineId = $sale->lines()->first()->id;

        Livewire::test(SaleReturnCreate::class)
            ->set('sale_id', $sale->id)
            ->assertSee('Noodles')
            ->set('items.0.checked', true)
            ->set('items.0.qty', '1')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('sale_returns', ['shop_id' => $shop->id, 'total' => '2400.00']);

        Livewire::test(SaleReturnIndex::class)->assertSee('RET-S-');
    }

    public function test_purchase_return_reduces_stock_and_payable(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);

        $purchase = app(CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '5', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [],
        ]);

        $return = app(CreatePurchaseReturn::class)->handle($shop, [
            'purchase_id' => $purchase->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['purchase_line_id' => $purchase->lines()->first()->id, 'quantity' => '2']],
        ]);

        $this->assertSame('RET-P-'.str_pad((string) $return->id, 6, '0', STR_PAD_LEFT), $return->reference);
        $this->assertSame('103.0000', (string) $product->refresh()->current_stock);
        $this->assertSame('6000.00', $purchase->refresh()->currentOutstanding());

        $movement = $product->stockMovements()->where('movement_type', 'PURCHASE_RETURN')->first();
        $this->assertNotNull($movement);
        $this->assertSame('-2.0000', (string) $movement->base_quantity);
    }

    public function test_second_sale_return_uses_updated_receivable_and_refunds_excess(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $cashId = $shop->paymentMethods()->where('name', 'Cash')->first()->id;

        $sale = app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '4', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2400']],
            'payments' => [[
                'payment_method_id' => $cashId,
                'amount' => '4800',
                'payment_date' => '2026-10-01',
                'note' => null,
            ]],
        ]);

        $lineId = $sale->lines()->first()->id;

        $first = app(CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['sale_line_id' => $lineId, 'quantity' => '1']],
        ]);

        $this->assertNull($first->refresh()->refund);
        $this->assertSame('2400.00', $sale->refresh()->currentOutstanding());

        // The form preview must agree with the action before anything is saved.
        $this->actingAs($shop->user);
        $component = Livewire::test(SaleReturnCreate::class)
            ->set('sale_id', $sale->id)
            ->set('items.0.checked', true)
            ->set('items.0.qty', '2');
        $this->assertSame('2400.00', $component->instance()->refundPreview());

        $second = app(CreateSaleReturn::class)->handle($shop, [
            'sale_id' => $sale->id,
            'return_date' => '2026-10-14',
            'note' => null,
            'refund_method_id' => $cashId,
            'lines' => [['sale_line_id' => $lineId, 'quantity' => '2']],
        ]);

        $this->assertNotNull($second->refresh()->refund);
        $this->assertSame('2400.00', (string) $second->refund->amount);
        $this->assertSame('0.00', $sale->refresh()->currentOutstanding());
    }

    public function test_second_purchase_return_uses_updated_payable_and_refunds_excess(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);
        $cashId = $shop->paymentMethods()->where('name', 'Cash')->first()->id;

        $purchase = app(CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '5', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [[
                'payment_method_id' => $cashId,
                'amount' => '4000',
                'payment_date' => '2026-10-01',
                'note' => null,
            ]],
        ]);

        $lineId = $purchase->lines()->first()->id;

        $first = app(CreatePurchaseReturn::class)->handle($shop, [
            'purchase_id' => $purchase->id,
            'return_date' => '2026-10-13',
            'note' => null,
            'lines' => [['purchase_line_id' => $lineId, 'quantity' => '1']],
        ]);

        $this->assertNull($first->refresh()->refund);
        $this->assertSame('4000.00', $purchase->refresh()->currentOutstanding());

        $second = app(CreatePurchaseReturn::class)->handle($shop, [
            'purchase_id' => $purchase->id,
            'return_date' => '2026-10-14',
            'note' => null,
            'refund_method_id' => $cashId,
            'lines' => [['purchase_line_id' => $lineId, 'quantity' => '3']],
        ]);

        $this->assertNotNull($second->refresh()->refund);
        $this->assertSame('2000.00', (string) $second->refund->amount);
        $this->assertSame('0.00', $purchase->refresh()->currentOutstanding());
    }
}
