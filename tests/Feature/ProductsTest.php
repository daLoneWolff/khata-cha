<?php

namespace Tests\Feature;

use App\Actions\Products\RecordStockAddition;
use App\Actions\Products\CreateProduct;
use App\Actions\Products\UpdateProduct;
use App\Actions\Shops\CreateShop;
use App\Models\Shop;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductsTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function productData(Shop $shop, array $overrides = []): array
    {
        return array_merge([
            'item_code' => 'RIC-001',
            'name' => 'Basmati Rice',
            'description' => null,
            'image_path' => null,
            'category_id' => $shop->categories()->firstOrCreate(['name' => 'Grains'])->id,
            'primary_unit_id' => $shop->units()->where('name', 'Bag')->first()->id,
            'secondary_unit_id' => $shop->units()->where('name', 'KG')->first()->id,
            'conversion_rate' => '50',
            'default_selling_price' => '2500',
            'default_purchase_price' => '2200',
            'low_stock_threshold' => '5',
            'opening_stock' => '20',
            'opening_unit_id' => $shop->units()->where('name', 'Bag')->first()->id,
        ], $overrides);
    }

    public function test_create_product_with_opening_stock(): void
    {
        $shop = $this->makeShop();

        $product = app(CreateProduct::class)->handle($shop, $this->productData($shop));

        $this->assertSame('20.0000', (string) $product->current_stock);
        $this->assertSame('2500.00', (string) $product->default_selling_price);

        $movement = $product->stockMovements()->first();
        $this->assertNotNull($movement);
        $this->assertSame(StockMovement::TYPE_OPENING, $movement->movement_type);
        $this->assertSame('20.0000', (string) $movement->base_quantity);
        $this->assertSame('Bag', $movement->unit_name_snapshot);
    }

    public function test_opening_stock_in_secondary_unit_converts_to_base(): void
    {
        $shop = $this->makeShop();
        $kgId = $shop->units()->where('name', 'KG')->first()->id;

        $product = app(CreateProduct::class)->handle($shop, $this->productData($shop, [
            'opening_stock' => '10',
            'opening_unit_id' => $kgId,
        ]));

        $this->assertSame('0.2000', (string) $product->current_stock);
    }

    public function test_item_code_unique_within_shop_but_reusable_across_shops(): void
    {
        $shopA = $this->makeShop('a@example.com');
        $shopB = $this->makeShop('b@example.com');

        app(CreateProduct::class)->handle($shopA, $this->productData($shopA));

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreateProduct::class)->handle($shopA, $this->productData($shopA));

        $productB = app(CreateProduct::class)->handle($shopB, $this->productData($shopB));
        $this->assertSame('RIC-001', $productB->item_code);
    }

    public function test_secondary_unit_requires_conversion_rate(): void
    {
        $shop = $this->makeShop();

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreateProduct::class)->handle($shop, $this->productData($shop, [
            'conversion_rate' => null,
        ]));
    }

    public function test_add_stock_increases_inventory_with_movement(): void
    {
        $shop = $this->makeShop();
        $product = app(CreateProduct::class)->handle($shop, $this->productData($shop));
        $kgId = $shop->units()->where('name', 'KG')->first()->id;

        $product = app(RecordStockAddition::class)->handle($product, [
            'quantity' => '25',
            'unit_id' => $kgId,
            'addition_date' => '2026-10-13',
            'remark' => 'Top up',
        ]);

        $this->assertSame('20.5000', (string) $product->current_stock);

        $addition = $product->stockMovements()->where('movement_type', StockMovement::TYPE_ADDITION)->first();
        $this->assertNotNull($addition);
        $this->assertSame('0.5000', (string) $addition->base_quantity);
        $this->assertSame('KG', $addition->unit_name_snapshot);
    }

    public function test_add_stock_with_foreign_unit_fails(): void
    {
        $shop = $this->makeShop();
        $product = app(CreateProduct::class)->handle($shop, $this->productData($shop));
        $otherUnit = $shop->units()->create(['name' => 'Truck']);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(RecordStockAddition::class)->handle($product, [
            'quantity' => '1',
            'unit_id' => $otherUnit->id,
            'addition_date' => '2026-10-13',
            'remark' => null,
        ]);
    }

    public function test_unit_structure_locked_once_history_exists(): void
    {
        $shop = $this->makeShop();
        $product = app(CreateProduct::class)->handle($shop, $this->productData($shop));
        $pieceId = $shop->units()->where('name', 'Piece')->first()->id;

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(UpdateProduct::class)->handle($product, [
            'name' => 'Basmati Rice',
            'description' => null,
            'image_path' => null,
            'category_id' => $product->category_id,
            'primary_unit_id' => $pieceId,
            'secondary_unit_id' => null,
            'conversion_rate' => null,
            'default_selling_price' => '2600',
            'default_purchase_price' => '2200',
            'low_stock_threshold' => '5',
        ]);
    }

    public function test_price_and_label_edits_keep_history(): void
    {
        $shop = $this->makeShop();
        $product = app(CreateProduct::class)->handle($shop, $this->productData($shop));

        $updated = app(UpdateProduct::class)->handle($product, [
            'name' => 'Basmati Rice Premium',
            'description' => null,
            'image_path' => null,
            'category_id' => $product->category_id,
            'primary_unit_id' => $product->primary_unit_id,
            'secondary_unit_id' => $product->secondary_unit_id,
            'conversion_rate' => '50',
            'default_selling_price' => '2700',
            'default_purchase_price' => '2200',
            'low_stock_threshold' => '5',
        ]);

        $this->assertSame('Basmati Rice Premium', $updated->name);
        $this->assertSame('2700.00', (string) $updated->default_selling_price);
        $this->assertSame('20.0000', (string) $updated->current_stock);
    }

    public function test_stock_status_transitions(): void
    {
        $shop = $this->makeShop();
        $product = app(CreateProduct::class)->handle($shop, $this->productData($shop));

        $this->assertSame('in_stock', $product->stockStatus());

        $product->current_stock = '5.0000';
        $product->save();
        $this->assertSame('low_stock', $product->refresh()->stockStatus());

        $product->current_stock = '0.0000';
        $product->save();
        $this->assertSame('out_of_stock', $product->refresh()->stockStatus());
    }
}
