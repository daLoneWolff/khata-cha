<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Shops\CreateShop;
use App\Livewire\Purchases\Create as PurchaseCreate;
use App\Livewire\Purchases\Index as PurchaseIndex;
use App\Livewire\Purchases\Show as PurchaseShow;
use App\Models\Product;
use App\Models\Shop;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PurchasesUiTest extends TestCase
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
            'opening_stock' => '10',
            'opening_unit_id' => $box->id,
        ]);
    }

    private function makeSupplier(Shop $shop): Supplier
    {
        return $shop->suppliers()->create(['name' => 'ABC Distributors', 'phone' => '9851000001']);
    }

    public function test_new_purchase_screen_completes_and_increases_stock(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);
        $supplier = $this->makeSupplier($shop);
        $cashId = $shop->paymentMethods()->where('name', 'Cash')->first()->id;

        Livewire::test(PurchaseCreate::class)
            ->set('supplier_id', $supplier->id)
            ->call('addProduct', $product->id)
            ->assertSee('Noodles')
            ->set('pay_method_id', $cashId)
            ->set('pay_amount', '2000')
            ->call('addPayment')
            ->call('complete')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('purchases', ['shop_id' => $shop->id, 'total' => '2000.00']);
        $this->assertSame('11.0000', (string) $product->refresh()->current_stock);
    }

    public function test_purchase_requires_supplier_and_due_date_when_unpaid(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);
        $product = $this->makeProduct($shop);

        Livewire::test(PurchaseCreate::class)
            ->call('addProduct', $product->id)
            ->call('complete')
            ->assertHasErrors();

        $this->assertDatabaseCount('purchases', 0);
    }

    public function test_purchases_list_and_detail_are_shop_scoped(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $supplierA = $this->makeSupplier($shopA);
        $purchaseA = $shopA->purchases()->create([
            'supplier_id' => $supplierA->id,
            'reference' => 'PUR-000001',
            'purchase_date' => '2026-10-13',
            'subtotal' => '100',
            'total' => '100',
            'paid_amount' => '100',
            'outstanding_amount' => '0',
            'status' => 'paid',
        ]);
        $supplierB = $shopB->suppliers()->create(['name' => 'Other', 'phone' => '9800000000']);
        $purchaseB = $shopB->purchases()->create([
            'supplier_id' => $supplierB->id,
            'reference' => 'PUR-000001',
            'purchase_date' => '2026-10-13',
            'subtotal' => '777',
            'total' => '777',
            'paid_amount' => '777',
            'outstanding_amount' => '0',
            'status' => 'paid',
        ]);

        Livewire::test(PurchaseIndex::class)
            ->assertSee('PUR-000001')
            ->assertDontSee('777.00');

        Livewire::test(PurchaseShow::class, ['id' => $purchaseA->id])
            ->assertSee('ABC Distributors');

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        Livewire::test(PurchaseShow::class, ['id' => $purchaseB->id]);
    }

    public function test_purchases_list_filters_by_date_range(): void
    {
        $shop = $this->makeShop('c@example.com');
        $this->actingAs($shop->user);
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);

        foreach (['2026-10-01' => 'PUR-000001', '2026-10-10' => 'PUR-000002', '2026-10-20' => 'PUR-000003'] as $date => $ref) {
            $shop->purchases()->create([
                'supplier_id' => $supplier->id,
                'reference' => $ref,
                'purchase_date' => $date,
                'subtotal' => '100',
                'total' => '100',
                'paid_amount' => '100',
                'outstanding_amount' => '0',
                'status' => 'paid',
            ]);
        }

        Livewire::test(PurchaseIndex::class)
            ->set('from', '2026-10-05')
            ->set('to', '2026-10-15')
            ->assertSee('PUR-000002')
            ->assertDontSee('PUR-000001')
            ->assertDontSee('PUR-000003');
    }
}
