<?php

namespace Tests\Feature;

use App\Actions\Payments\RecordCustomerPayment;
use App\Actions\Payments\RecordSupplierPayment;
use App\Actions\Products\CreateProduct;
use App\Actions\Purchases\CreatePurchase;
use App\Actions\Sales\CreateSale;
use App\Actions\Shops\CreateShop;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentsTest extends TestCase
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

    private function creditSale(Shop $shop, $customer, string $total, string $date): \App\Models\Sale
    {
        $product = $shop->products()->first() ?? $this->makeProduct($shop);

        return app(CreateSale::class)->handle($shop, [
            'customer_id' => $customer->id,
            'sale_date' => $date,
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [
                [
                    'product_id' => $product->id,
                    'quantity' => (string) ($total / 2400),
                    'unit_id' => $product->primary_unit_id,
                    'unit_price' => '2400',
                ],
            ],
            'payments' => [],
        ]);
    }

    public function test_customer_payment_allocates_fifo_by_default(): void
    {
        $shop = $this->makeShop();
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);

        $first = $this->creditSale($shop, $customer, '4800', '2026-10-01');
        $second = $this->creditSale($shop, $customer, '7200', '2026-10-05');

        $allocations = RecordCustomerPayment::fifoFor($shop, $customer->id, '5000');

        $this->assertSame([
            ['sale_id' => $first->id, 'amount' => '4800.00'],
            ['sale_id' => $second->id, 'amount' => '200.00'],
        ], $allocations);

        $payment = app(RecordCustomerPayment::class)->handle($shop, [
            'customer_id' => $customer->id,
            'amount' => '5000',
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'payment_date' => '2026-10-13',
            'note' => null,
            'allocations' => $allocations,
        ]);

        $this->assertSame('CPAY-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT), $payment->reference);
        $this->assertSame('0.00', $first->currentOutstanding());
        $this->assertSame('7000.00', $second->currentOutstanding());
    }

    public function test_customer_overpayment_is_rejected(): void
    {
        $shop = $this->makeShop();
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $sale = $this->creditSale($shop, $customer, '4800', '2026-10-01');

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(RecordCustomerPayment::class)->handle($shop, [
            'customer_id' => $customer->id,
            'amount' => '5000',
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'payment_date' => '2026-10-13',
            'note' => null,
            'allocations' => [['sale_id' => $sale->id, 'amount' => '5000']],
        ]);
    }

    public function test_allocation_cannot_exceed_sale_outstanding(): void
    {
        $shop = $this->makeShop();
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $first = $this->creditSale($shop, $customer, '4800', '2026-10-01');
        $this->creditSale($shop, $customer, '7200', '2026-10-05');

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(RecordCustomerPayment::class)->handle($shop, [
            'customer_id' => $customer->id,
            'amount' => '5000',
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'payment_date' => '2026-10-13',
            'note' => null,
            'allocations' => [['sale_id' => $first->id, 'amount' => '5000']],
        ]);
    }

    public function test_allocation_sum_must_equal_payment(): void
    {
        $shop = $this->makeShop();
        $customer = $shop->customers()->create(['name' => 'Ramesh', 'phone' => '9841000001']);
        $sale = $this->creditSale($shop, $customer, '4800', '2026-10-01');

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(RecordCustomerPayment::class)->handle($shop, [
            'customer_id' => $customer->id,
            'amount' => '4000',
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'payment_date' => '2026-10-13',
            'note' => null,
            'allocations' => [['sale_id' => $sale->id, 'amount' => '3000']],
        ]);
    }

    public function test_supplier_payment_allocates_fifo(): void
    {
        $shop = $this->makeShop();
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);
        $product = $this->makeProduct($shop);

        $first = app(CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [],
        ]);
        $second = app(CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-05',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '3', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [],
        ]);

        $allocations = RecordSupplierPayment::fifoFor($shop, $supplier->id, '5000');

        $this->assertSame([
            ['purchase_id' => $first->id, 'amount' => '4000.00'],
            ['purchase_id' => $second->id, 'amount' => '1000.00'],
        ], $allocations);

        app(RecordSupplierPayment::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'amount' => '5000',
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'payment_date' => '2026-10-13',
            'note' => null,
            'allocations' => $allocations,
        ]);

        $this->assertSame('0.00', $first->currentOutstanding());
        $this->assertSame('5000.00', $second->currentOutstanding());
    }

    public function test_supplier_overpayment_is_rejected(): void
    {
        $shop = $this->makeShop();
        $supplier = $shop->suppliers()->create(['name' => 'ABC', 'phone' => '9851000001']);
        $product = $this->makeProduct($shop);

        $purchase = app(CreatePurchase::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'purchase_date' => '2026-10-01',
            'due_date' => '2026-10-30',
            'note' => null,
            'lines' => [['product_id' => $product->id, 'quantity' => '2', 'unit_id' => $product->primary_unit_id, 'unit_price' => '2000']],
            'payments' => [],
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(RecordSupplierPayment::class)->handle($shop, [
            'supplier_id' => $supplier->id,
            'amount' => '5000',
            'payment_method_id' => $shop->paymentMethods()->where('name', 'Cash')->first()->id,
            'payment_date' => '2026-10-13',
            'note' => null,
            'allocations' => [['purchase_id' => $purchase->id, 'amount' => '5000']],
        ]);
    }
}
