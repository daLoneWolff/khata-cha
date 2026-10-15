<?php

namespace Tests\Feature;

use App\Actions\Products\CreateProduct;
use App\Actions\Purchases\CreatePurchase;
use App\Actions\Shops\CreateShop;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Shop;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchasesTest extends TestCase
{
    use RefreshDatabase;

    private function makeShop(string $email = 'ram@example.com'): Shop
    {
        $user = User::factory()->create(['email' => $email]);

        return app(CreateShop::class)->handle($user, 'ABC Kirana Store');
    }

    private function makeProduct(Shop $shop, string $code = 'NOD-001'): Product
    {
        $box = $shop->units()->where('name', 'Box')->first();

        return app(CreateProduct::class)->handle($shop, [
            'item_code' => $code,
            'name' => 'Product '.$code,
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

    private function purchaseData(Shop $shop, Supplier $supplier, Product $product, array $overrides = []): array
    {
        return array_merge([
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-13',
            'due_date' => null,
            'note' => null,
            'lines' => [
                [
                    'product_id' => $product->id,
                    'quantity' => '5',
                    'unit_id' => $product->primary_unit_id,
                    'unit_price' => '2000',
                ],
            ],
            'payments' => [
                [
                    'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
                    'amount' => '10000',
                    'payment_date' => '2026-10-13',
                    'note' => null,
                ],
            ],
        ], $overrides);
    }

    public function test_paid_purchase_increases_stock(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $supplier = $this->makeSupplier($shop);

        $purchase = app(CreatePurchase::class)->handle($shop, $this->purchaseData($shop, $supplier, $product));

        $this->assertSame(Purchase::STATUS_PAID, $purchase->status);
        $this->assertSame($supplier->id, $purchase->supplier_id);
        $this->assertSame('PUR-'.str_pad((string) $purchase->id, 6, '0', STR_PAD_LEFT), $purchase->reference);
        $this->assertSame('15.0000', (string) $product->refresh()->current_stock);

        $movement = $product->stockMovements()->where('movement_type', 'PURCHASE')->first();
        $this->assertNotNull($movement);
        $this->assertSame('5.0000', (string) $movement->base_quantity);
    }

    public function test_unpaid_purchase_creates_payable_and_requires_due_date(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $supplier = $this->makeSupplier($shop);

        $purchase = app(CreatePurchase::class)->handle($shop, $this->purchaseData($shop, $supplier, $product, [
            'payments' => [],
            'due_date' => '2026-10-20',
        ]));

        $this->assertSame(Purchase::STATUS_UNPAID, $purchase->status);
        $this->assertSame('10000.00', (string) $purchase->outstanding_amount);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreatePurchase::class)->handle($shop, $this->purchaseData($shop, $supplier, $product, [
            'payments' => [],
        ]));
    }

    public function test_supplier_is_always_required(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);

        $data = $this->purchaseData($shop, $this->makeSupplier($shop), $product);
        unset($data['supplier_id']);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreatePurchase::class)->handle($shop, $data);
    }

    public function test_purchase_price_does_not_change_selling_price(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $supplier = $this->makeSupplier($shop);

        $data = $this->purchaseData($shop, $supplier, $product);
        $data['lines'][0]['unit_price'] = '2300';
        $data['payments'][0]['amount'] = '11500';

        app(CreatePurchase::class)->handle($shop, $data);

        $this->assertSame('2400.00', (string) $product->refresh()->default_selling_price);
        $this->assertSame('2300.00', (string) $product->purchaseLines()->first()->unit_price);
    }

    public function test_overpayment_is_rejected(): void
    {
        $shop = $this->makeShop();
        $product = $this->makeProduct($shop);
        $supplier = $this->makeSupplier($shop);

        $data = $this->purchaseData($shop, $supplier, $product);
        $data['payments'][0]['amount'] = '20000';

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(CreatePurchase::class)->handle($shop, $data);

        $this->assertSame(0, Purchase::count());
    }
}
