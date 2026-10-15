<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Sales\CreateSale;
use App\Actions\Shops\CreateShop;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function makeProduct(Shop $shop, string $code = 'NOD-001', string $stock = '45', string $price = '2400'): Product
    {
        $bag = $shop->units()->where('name', 'Box')->first();

        return app(CreateProduct::class)->handle($shop, [
            'item_code' => $code,
            'name' => 'Product '.$code,
            'description' => null,
            'image_path' => null,
            'category_id' => $shop->categories()->firstOrCreate(['name' => 'Snacks'])->id,
            'primary_unit_id' => $bag->id,
            'secondary_unit_id' => null,
            'conversion_rate' => null,
            'default_selling_price' => $price,
            'default_purchase_price' => '2000',
            'low_stock_threshold' => '5',
            'opening_stock' => $stock,
            'opening_unit_id' => $bag->id,
        ]);
    }

    private function saleData(Product $product, array $overrides = []): array
    {
        return array_merge([
            'customer_id' => null,
            'sale_date' => '2026-10-13',
            'due_date' => null,
            'note' => null,
            'lines' => [
                [
                    'product_id' => $product->id,
                    'quantity' => '2',
                    'unit_id' => $product->primary_unit_id,
                    'unit_price' => '2400',
                ],
            ],
            'payments' => [
                [
                    'payment_method_id' => $product->shop->paymentMethods()->where('name', 'Cash')->first()->id,
                    'amount' => '4800',
                    'payment_date' => '2026-10-13',
                    'note' => null,
                ],
            ],
        ], $overrides);
    }

    public function test_fully_paid_walk_in_sale_needs_no_customer(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);

        $sale = app(CreateSale::class)->handle($shop, $this->saleData($product));

        $this->assertSame(Sale::STATUS_PAID, $sale->status);
        $this->assertNull($sale->customer_id);
        $this->assertSame('4800.00', (string) $sale->total);
        $this->assertSame('0.00', (string) $sale->outstanding_amount);
        $this->assertSame('SALE-'.str_pad((string) $sale->id, 6, '0', STR_PAD_LEFT), $sale->reference);
        $this->assertSame('43.0000', (string) $product->refresh()->current_stock);

        $line = $sale->lines()->first();
        $this->assertSame('Product NOD-001', $line->product_name_snapshot);
        $this->assertSame('2.0000', (string) $line->base_quantity);

        $movement = $product->stockMovements()->where('movement_type', 'SALE')->first();
        $this->assertNotNull($movement);
        $this->assertSame('-2.0000', (string) $movement->base_quantity);
        $this->assertSame($sale->reference, $movement->reference_label);
    }

    public function test_partially_paid_sale_requires_customer_and_due_date(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        $sale = app(CreateSale::class)->handle($shop, $this->saleData($product, [
            'customer_id' => $customer->id,
            'due_date' => '2026-10-20',
            'payments' => [
                [
                    'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
                    'amount' => '3000',
                    'payment_date' => '2026-10-13',
                    'note' => null,
                ],
            ],
        ]));

        $this->assertSame(Sale::STATUS_PARTIALLY_PAID, $sale->status);
        $this->assertSame($customer->id, $sale->customer_id);
        $this->assertSame('1800.00', (string) $sale->outstanding_amount);
    }

    public function test_credit_sale_without_customer_is_rejected(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreateSale::class)->handle($shop, $this->saleData($product, [
            'payments' => [],
        ]));
    }

    public function test_overpayment_is_rejected(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);

        $data = $this->saleData($product);
        $data['payments'][0]['amount'] = '5000';

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreateSale::class)->handle($shop, $data);
    }

    public function test_insufficient_stock_rolls_everything_back(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop, 'NOD-001', '5');

        $data = $this->saleData($product);
        $data['lines'][0]['quantity'] = '6';

        try {
            app(CreateSale::class)->handle($shop, $data);
            $this->fail('Expected a validation exception for insufficient stock.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->assertSame(0, Sale::count());
            $this->assertDatabaseMissing('sale_lines', ['product_id' => $product->id]);
            $this->assertDatabaseMissing('sale_payments', []);
            $this->assertSame('5.0000', (string) $product->refresh()->current_stock);
        }
    }

    public function test_sale_in_secondary_unit_converts_stock(): void
    {
        $shop = $this->makeShop();
        $bag = $shop->units()->where('name', 'Bag')->first();
        $kg = $shop->units()->where('name', 'KG')->first();

        $product = app(CreateProduct::class)->handle($shop, [
            'item_code' => 'RIC-001',
            'name' => 'Rice',
            'description' => null,
            'image_path' => null,
            'category_id' => $shop->categories()->firstOrCreate(['name' => 'Grains'])->id,
            'primary_unit_id' => $bag->id,
            'secondary_unit_id' => $kg->id,
            'conversion_rate' => '50',
            'default_selling_price' => '2500',
            'default_purchase_price' => '2200',
            'low_stock_threshold' => '1',
            'opening_stock' => '2',
            'opening_unit_id' => $bag->id,
        ]);

        $sale = app(CreateSale::class)->handle($shop, [
            'customer_id' => null,
            'sale_date' => '2026-10-13',
            'due_date' => null,
            'note' => null,
            'lines' => [
                ['product_id' => $product->id, 'quantity' => '10', 'unit_id' => $kg->id, 'unit_price' => '50'],
            ],
            'payments' => [
                [
                    'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
                    'amount' => '500',
                    'payment_date' => '2026-10-13',
                    'note' => null,
                ],
            ],
        ]);

        $this->assertSame(Sale::STATUS_PAID, $sale->status);
        $this->assertSame('1.8000', (string) $product->refresh()->current_stock);
        $this->assertSame('0.2000', (string) $sale->lines()->first()->base_quantity);
        $this->assertSame('KG', $sale->lines()->first()->unit_name_snapshot);
    }

    public function test_duplicate_product_lines_rejected(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);

        $data = $this->saleData($product);
        $data['lines'][] = $data['lines'][0];

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreateSale::class)->handle($shop, $data);
    }
}
