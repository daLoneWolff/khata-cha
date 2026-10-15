<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Shops\CreateShop;
use App\Livewire\Sales\Create as SaleCreate;
use App\Livewire\Sales\Index as SaleIndex;
use App\Livewire\Sales\Show as SaleShow;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SalesUiTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function makeProduct(Shop $shop): \App\Models\Product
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
            'opening_stock' => '45',
            'opening_unit_id' => $box->id,
        ]);
    }

    public function test_new_sale_screen_completes_paid_walk_in_sale(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $cashId = $shop->paymentMethods()->where('name', 'Cash')->first()->id;

        Livewire::test(SaleCreate::class)
            ->call('addProduct', $product->id)
            ->assertSee('Noodles')
            ->set('pay_method_id', $cashId)
            ->set('pay_amount', '2400')
            ->call('addPayment')
            ->call('complete')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('sales', ['shop_id' => $shop->id, 'total' => '2400.00']);
        $this->assertSame('44.0000', (string) $product->refresh()->current_stock);
    }

    public function test_new_sale_screen_blocks_credit_without_customer(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);

        Livewire::test(SaleCreate::class)
            ->call('addProduct', $product->id)
            ->call('complete')
            ->assertHasErrors();

        $this->assertDatabaseCount('sales', 0);
    }

    public function test_sales_list_shows_only_own_sales(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $shopA->sales()->create([
            'reference' => 'SALE-000001',
            'sale_date' => '2026-10-13',
            'subtotal' => '100',
            'total' => '100',
            'paid_amount' => '100',
            'outstanding_amount' => '0',
            'status' => 'paid',
        ]);
        $shopB->sales()->create([
            'reference' => 'SALE-000001',
            'sale_date' => '2026-10-13',
            'subtotal' => '999',
            'total' => '999',
            'paid_amount' => '999',
            'outstanding_amount' => '0',
            'status' => 'paid',
        ]);

        Livewire::test(SaleIndex::class)
            ->assertSee('SALE-000001')
            ->assertDontSee('999.00');
    }

    public function test_sale_detail_renders_lines_and_payments(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $cashId = $shop->paymentMethods()->where('name', 'Cash')->first()->id;

        $saleId = null;
        Livewire::test(SaleCreate::class)
            ->call('addProduct', $product->id)
            ->set('pay_method_id', $cashId)
            ->set('pay_amount', '2400')
            ->call('addPayment')
            ->call('complete');

        $saleId = $shop->sales()->first()->id;

        Livewire::test(SaleShow::class, ['id' => $saleId])
            ->assertSee('Noodles')
            ->assertSee('Paid');
    }

    public function test_sales_list_filters_by_date_range(): void
    {
        $shop = $this->makeShop('a@example.com');
        $this->actingAs($shop->user);

        foreach (['2026-10-01' => 'SALE-000001', '2026-10-10' => 'SALE-000002', '2026-10-20' => 'SALE-000003'] as $date => $ref) {
            $shop->sales()->create([
                'reference' => $ref,
                'sale_date' => $date,
                'subtotal' => '100',
                'total' => '100',
                'paid_amount' => '100',
                'outstanding_amount' => '0',
                'status' => 'paid',
            ]);
        }

        \Livewire\Livewire::test(SaleIndex::class)
            ->set('from', '2026-10-05')
            ->set('to', '2026-10-15')
            ->assertSee('SALE-000002')
            ->assertDontSee('SALE-000001')
            ->assertDontSee('SALE-000003');
    }

    public function test_cannot_open_other_shops_sale(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $other = $shopB->sales()->create([
            'reference' => 'SALE-000001',
            'sale_date' => '2026-10-13',
            'subtotal' => '100',
            'total' => '100',
            'paid_amount' => '100',
            'outstanding_amount' => '0',
            'status' => 'paid',
        ]);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        Livewire::test(SaleShow::class, ['id' => $other->id]);
    }
}
