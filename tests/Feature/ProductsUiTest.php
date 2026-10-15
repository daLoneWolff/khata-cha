<?php

namespace Tests\Feature;

use App\Actions\Shops\CreateShop;
use App\Livewire\Products\AddStock;
use App\Livewire\Products\Create;
use App\Livewire\Products\Index;
use App\Livewire\Products\Show;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductsUiTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function formData(Shop $shop): array
    {
        return [
            'name' => 'Basmati Rice',
            'item_code' => 'RIC-001',
            'description' => '',
            'category_id' => $shop->categories()->create(['name' => 'Grains'])->id,
            'primary_unit_id' => $shop->units()->where('name', 'Bag')->first()->id,
            'secondary_unit_id' => $shop->units()->where('name', 'KG')->first()->id,
            'conversion_rate' => '50',
            'default_selling_price' => '2500',
            'default_purchase_price' => '2200',
            'opening_stock' => '20',
            'opening_unit_id' => $shop->units()->where('name', 'Bag')->first()->id,
            'low_stock_threshold' => '5',
        ];
    }

    public function test_create_screen_saves_product_and_redirects(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $data = $this->formData($shop);

        Livewire::test(Create::class)
            ->set('name', $data['name'])
            ->set('item_code', $data['item_code'])
            ->set('description', $data['description'])
            ->set('category_id', $data['category_id'])
            ->set('primary_unit_id', $data['primary_unit_id'])
            ->set('secondary_unit_id', $data['secondary_unit_id'])
            ->set('conversion_rate', $data['conversion_rate'])
            ->set('default_selling_price', $data['default_selling_price'])
            ->set('default_purchase_price', $data['default_purchase_price'])
            ->set('opening_stock', $data['opening_stock'])
            ->set('opening_unit_id', $data['opening_unit_id'])
            ->set('low_stock_threshold', $data['low_stock_threshold'])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'shop_id' => $shop->id,
            'item_code' => 'RIC-001',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'shop_id' => $shop->id,
            'movement_type' => 'OPENING',
        ]);
    }

    public function test_create_screen_rejects_duplicate_item_code(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $data = $this->formData($shop);

        foreach (['RIC-001', 'RIC-001'] as $i => $code) {
            $test = Livewire::test(Create::class);
            foreach ($data as $key => $value) {
                $test->set($key, $key === 'category_id' && $i > 0 ? $shop->categories()->first()->id : $value);
            }
            $test->set('item_code', $code)->call('save');
            if ($i === 0) {
                $test->assertHasNoErrors();
            } else {
                $test->assertHasErrors('item_code');
            }
        }
    }

    public function test_index_lists_only_own_products(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $shopA->products()->create([
            'category_id' => $shopA->categories()->create(['name' => 'Grains'])->id,
            'item_code' => 'A-001',
            'name' => 'Shop A Rice',
            'primary_unit_id' => $shopA->units()->first()->id,
            'default_selling_price' => '100',
            'default_purchase_price' => '80',
            'low_stock_threshold' => '0',
        ]);
        $shopB->products()->create([
            'category_id' => $shopB->categories()->create(['name' => 'Grains'])->id,
            'item_code' => 'B-001',
            'name' => 'Shop B Rice',
            'primary_unit_id' => $shopB->units()->first()->id,
            'default_selling_price' => '100',
            'default_purchase_price' => '80',
            'low_stock_threshold' => '0',
        ]);

        Livewire::test(Index::class)
            ->assertSee('Shop A Rice')
            ->assertDontSee('Shop B Rice');
    }

    public function test_cannot_open_other_shops_product(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');
        $this->actingAs($shopA->user);

        $other = $shopB->products()->create([
            'category_id' => $shopB->categories()->create(['name' => 'Grains'])->id,
            'item_code' => 'B-001',
            'name' => 'Shop B Rice',
            'primary_unit_id' => $shopB->units()->first()->id,
            'default_selling_price' => '100',
            'default_purchase_price' => '80',
            'low_stock_threshold' => '0',
        ]);

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        Livewire::test(Show::class, ['id' => $other->id]);
    }

    public function test_add_stock_screen_updates_inventory(): void
    {
        $shop = $this->makeShop();
        $this->actingAs($shop->user);

        $product = $shop->products()->create([
            'category_id' => $shop->categories()->create(['name' => 'Grains'])->id,
            'item_code' => 'RIC-001',
            'name' => 'Basmati Rice',
            'primary_unit_id' => $shop->units()->where('name', 'Bag')->first()->id,
            'secondary_unit_id' => $shop->units()->where('name', 'KG')->first()->id,
            'conversion_rate' => '50',
            'default_selling_price' => '2500',
            'default_purchase_price' => '2200',
            'low_stock_threshold' => '5',
        ]);
        $product->current_stock = '20.0000';
        $product->save();

        Livewire::test(AddStock::class, ['id' => $product->id])
            ->set('quantity', '25')
            ->set('unit_id', $shop->units()->where('name', 'KG')->first()->id)
            ->set('addition_date', '2026-10-13')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertSame('20.5000', (string) $product->refresh()->current_stock);
    }
}
