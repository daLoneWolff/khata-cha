<?php

namespace Tests\Feature;

use App\Actions\Shops\CreateShop;
use App\Livewire\Customers\Create as CustomerCreate;
use App\Livewire\Customers\Index as CustomerIndex;
use App\Livewire\Customers\Show as CustomerShow;
use App\Livewire\Suppliers\Create as SupplierCreate;
use App\Livewire\Suppliers\Index as SupplierIndex;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CustomersSuppliersTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    public function test_create_customer_and_supplier(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        Livewire::test(CustomerCreate::class)
            ->set('name', 'Ramesh Thapa')
            ->set('phone', '9841000001')
            ->set('address', 'Kalimati')
            ->set('note', 'Pays Saturdays')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('customers', [
            'shop_id' => $shop->id,
            'name' => 'Ramesh Thapa',
            'phone' => '9841000001',
        ]);

        Livewire::test(SupplierCreate::class)
            ->set('name', 'ABC Distributors')
            ->set('phone', '9851000001')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('suppliers', [
            'shop_id' => $shop->id,
            'name' => 'ABC Distributors',
        ]);
    }

    public function test_customer_photo_is_stored(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        \Illuminate\Support\Facades\Storage::fake('public');

        Livewire::test(CustomerCreate::class)
            ->set('name', 'Ramesh Thapa')
            ->set('phone', '9841000001')
            ->set('photo', \Illuminate\Http\UploadedFile::fake()->create('ramesh.jpg', 100, 'image/jpeg'))
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $customer = $shop->customers()->first();
        $this->assertNotNull($customer->image_path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($customer->image_path);
    }

    public function test_name_and_phone_are_required(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        Livewire::test(CustomerCreate::class)
            ->set('name', '')
            ->set('phone', '')
            ->call('save')
            ->assertHasErrors(['name', 'phone']);

        Livewire::test(SupplierCreate::class)
            ->set('name', '')
            ->set('phone', '')
            ->call('save')
            ->assertHasErrors(['name', 'phone']);

        $this->assertDatabaseCount('customers', 0);
        $this->assertDatabaseCount('suppliers', 0);
    }

    public function test_lists_are_isolated_per_shop(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $shopA->customers()->create(['name' => 'Mine', 'phone' => '9800000001']);
        $shopB->customers()->create(['name' => 'Theirs', 'phone' => '9800000002']);
        $shopA->suppliers()->create(['name' => 'My Supplier', 'phone' => '9800000003']);
        $shopB->suppliers()->create(['name' => 'Their Supplier', 'phone' => '9800000004']);

        Livewire::test(CustomerIndex::class)
            ->assertSee('Mine')
            ->assertDontSee('Theirs');

        Livewire::test(SupplierIndex::class)
            ->assertSee('My Supplier')
            ->assertDontSee('Their Supplier');
    }

    public function test_cannot_open_other_shops_customer(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $other = $shopB->customers()->create(['name' => 'Theirs', 'phone' => '9800000002']);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        Livewire::test(CustomerShow::class, ['id' => $other->id]);
    }

    public function test_customer_list_shows_live_outstanding_and_overdue(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $box = $shop->units()->where('name', 'Box')->first();
        $product = app(\App\Actions\Products\CreateProduct::class)->handle($shop, [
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

        app(\App\Actions\Sales\CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => '2026-10-01',
            'due_date' => '2000-01-01',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $box->id, 'unit_price' => '2400']],
            'payments' => [],
        ]);

        \Livewire\Livewire::test(\App\Livewire\Customers\Index::class)
            ->assertSee('4,800.00')
            ->assertSee('Overdue');

        \Livewire\Livewire::test(\App\Livewire\Customers\Show::class, ['id' => $customer->id])
            ->assertSee('Unpaid')
            ->assertSee('Overdue');
    }

    public function test_delete_customer_and_supplier(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $customer = $shop->customers()->create(['name' => 'Temp', 'phone' => '9800000001']);
        $supplier = $shop->suppliers()->create(['name' => 'Temp Co', 'phone' => '9800000002']);

        Livewire::test(CustomerIndex::class)->call('destroy', $customer->id);
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);

        Livewire::test(SupplierIndex::class)->call('destroy', $supplier->id);
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }
}
