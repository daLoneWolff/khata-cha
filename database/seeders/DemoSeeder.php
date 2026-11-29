<?php

namespace Database\Seeders;

use App\Actions\Expenses\CreateExpense;
use App\Actions\Payments\RecordCustomerPayment;
use App\Actions\Payments\RecordSupplierPayment;
use App\Actions\Products\CreateProduct;
use App\Actions\Purchases\CreatePurchase;
use App\Actions\Returns\CreatePurchaseReturn;
use App\Actions\Returns\CreateSaleReturn;
use App\Actions\Sales\CreateSale;
use App\Actions\Shops\CreateShop;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Shop;
use App\Models\Supplier;
use App\Models\User;
use App\Support\NotificationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Demo data for a small Nepali kirana shop.
 *
 * Everything is created through the same actions the UI uses, so no
 * business rules are bypassed. Running this again is safe: it skips the
 * business data if the demo shop already has products. In production the
 * seeder only runs when DEMO_SEED_ENABLED is explicitly enabled.
 */
class DemoSeeder extends Seeder
{
    public const EMAIL = 'demo@khata.local';

    public const PASSWORD = 'KhataDemo2026!';

    public function run(): void
    {
        if (app()->environment('production') && ! config('app.demo_seed_enabled')) {
            $this->command?->warn('Demo seeder skipped in production. Set DEMO_SEED_ENABLED=true to opt in.');

            return;
        }

        $user = User::firstOrCreate(
            ['email' => self::EMAIL],
            [
                'name' => 'Demo Owner',
                'password' => Hash::make(self::PASSWORD),
            ]
        );

        $shop = $user->shop;

        if (! $shop) {
            $shop = app(CreateShop::class)->handle($user, 'ABC Kirana Store');
            $shop->update([
                'address' => 'New Road, Kathmandu, Nepal',
                'phone' => '9860000000',
            ]);
        }

        if ($shop->products()->exists()) {
            NotificationService::syncFor($user);
            $this->command?->info('Demo data already present; nothing to do.');

            return;
        }

        DB::transaction(function () use ($shop) {
            $this->seedCategories($shop);

            $products = $this->seedProducts($shop);
            $customers = $this->seedCustomers($shop);
            $suppliers = $this->seedSuppliers($shop);

            $unit = fn (string $name): int => (int) $shop->units()->where('name', $name)->firstOrFail()->id;
            $method = fn (string $name): int => (int) $shop->paymentMethods()->where('name', $name)->firstOrFail()->id;
            $expenseCategory = fn (string $name): int => (int) $shop->expenseCategories()->where('name', $name)->firstOrFail()->id;

            // Purchases: paid, partially paid, and overdue.
            $purchase1 = app(CreatePurchase::class)->handle($shop, [
                'supplier_id' => $suppliers['abc']->id,
                'purchase_date' => today()->subDays(8)->toDateString(),
                'note' => 'Weekly restock',
                'lines' => [
                    ['product_id' => $products['oil']->id, 'quantity' => '10', 'unit_id' => $unit('Liter'), 'unit_price' => '160.00'],
                    ['product_id' => $products['rice']->id, 'quantity' => '20', 'unit_id' => $unit('KG'), 'unit_price' => '150.00'],
                    ['product_id' => $products['sugar']->id, 'quantity' => '10', 'unit_id' => $unit('KG'), 'unit_price' => '52.00'],
                ],
                'payments' => [
                    [
                        'payment_method_id' => $method('Cash'),
                        'amount' => '5120.00',
                        'payment_date' => today()->subDays(8)->toDateString(),
                    ],
                ],
            ]);

            $purchase2 = app(CreatePurchase::class)->handle($shop, [
                'supplier_id' => $suppliers['sharma']->id,
                'purchase_date' => today()->subDays(6)->toDateString(),
                'due_date' => today()->addDays(7)->toDateString(),
                'note' => 'Snacks and tea',
                'lines' => [
                    ['product_id' => $products['noodles']->id, 'quantity' => '50', 'unit_id' => $unit('Pack'), 'unit_price' => '18.00'],
                    ['product_id' => $products['biscuits']->id, 'quantity' => '60', 'unit_id' => $unit('Pack'), 'unit_price' => '14.00'],
                    ['product_id' => $products['tea']->id, 'quantity' => '12', 'unit_id' => $unit('Pack'), 'unit_price' => '65.00'],
                ],
                'payments' => [
                    [
                        'payment_method_id' => $method('Bank'),
                        'amount' => '1000.00',
                        'payment_date' => today()->subDays(6)->toDateString(),
                    ],
                ],
            ]);

            app(CreatePurchase::class)->handle($shop, [
                'supplier_id' => $suppliers['everest']->id,
                'purchase_date' => today()->subDays(20)->toDateString(),
                'due_date' => today()->subDays(5)->toDateString(),
                'note' => 'Unpaid wholesale bill',
                'lines' => [
                    ['product_id' => $products['shampoo']->id, 'quantity' => '12', 'unit_id' => $unit('Bottle'), 'unit_price' => '135.00'],
                    ['product_id' => $products['soap']->id, 'quantity' => '24', 'unit_id' => $unit('Piece'), 'unit_price' => '40.00'],
                    ['product_id' => $products['water']->id, 'quantity' => '100', 'unit_id' => $unit('Bottle'), 'unit_price' => '12.00'],
                ],
                'payments' => [],
            ]);

            // Sales: paid walk-in, partial credit, overdue credit, and due today.
            $sale1 = app(CreateSale::class)->handle($shop, [
                'sale_date' => today()->subDays(2)->toDateString(),
                'note' => 'Walk-in customer',
                'lines' => [
                    ['product_id' => $products['noodles']->id, 'quantity' => '5', 'unit_id' => $unit('Pack'), 'unit_price' => '25.00'],
                    ['product_id' => $products['biscuits']->id, 'quantity' => '6', 'unit_id' => $unit('Pack'), 'unit_price' => '20.00'],
                    ['product_id' => $products['water']->id, 'quantity' => '10', 'unit_id' => $unit('Bottle'), 'unit_price' => '20.00'],
                ],
                'payments' => [
                    [
                        'payment_method_id' => $method('Cash'),
                        'amount' => '445.00',
                        'payment_date' => today()->subDays(2)->toDateString(),
                    ],
                ],
            ]);

            $sale2 = app(CreateSale::class)->handle($shop, [
                'customer_id' => $customers['ramesh']->id,
                'sale_date' => today()->subDays(5)->toDateString(),
                'due_date' => today()->addDays(10)->toDateString(),
                'note' => 'Monthly grocery credit',
                'lines' => [
                    ['product_id' => $products['rice']->id, 'quantity' => '5', 'unit_id' => $unit('KG'), 'unit_price' => '180.00'],
                    ['product_id' => $products['oil']->id, 'quantity' => '2', 'unit_id' => $unit('Liter'), 'unit_price' => '190.00'],
                    ['product_id' => $products['sugar']->id, 'quantity' => '2', 'unit_id' => $unit('KG'), 'unit_price' => '65.00'],
                ],
                'payments' => [
                    [
                        'payment_method_id' => $method('Cash'),
                        'amount' => '500.00',
                        'payment_date' => today()->subDays(5)->toDateString(),
                    ],
                ],
            ]);

            app(CreateSale::class)->handle($shop, [
                'customer_id' => $customers['sita']->id,
                'sale_date' => today()->subDays(12)->toDateString(),
                'due_date' => today()->subDays(3)->toDateString(),
                'note' => 'Overdue credit sale',
                'lines' => [
                    ['product_id' => $products['tea']->id, 'quantity' => '2', 'unit_id' => $unit('Pack'), 'unit_price' => '85.00'],
                    ['product_id' => $products['soap']->id, 'quantity' => '3', 'unit_id' => $unit('Piece'), 'unit_price' => '55.00'],
                ],
                'payments' => [],
            ]);

            app(CreateSale::class)->handle($shop, [
                'customer_id' => $customers['hari']->id,
                'sale_date' => today()->subDay()->toDateString(),
                'lines' => [
                    ['product_id' => $products['shampoo']->id, 'quantity' => '2', 'unit_id' => $unit('Bottle'), 'unit_price' => '180.00'],
                    ['product_id' => $products['water']->id, 'quantity' => '5', 'unit_id' => $unit('Bottle'), 'unit_price' => '20.00'],
                ],
                'payments' => [
                    [
                        'payment_method_id' => $method('Bank'),
                        'amount' => '460.00',
                        'payment_date' => today()->subDay()->toDateString(),
                    ],
                ],
            ]);

            // A healthy cash sale today keeps "Today's Sales" positive even
            // after today's refund is subtracted.
            app(CreateSale::class)->handle($shop, [
                'sale_date' => today()->toDateString(),
                'note' => 'Today cash counter sales',
                'lines' => [
                    ['product_id' => $products['rice']->id, 'quantity' => '30', 'unit_id' => $unit('KG'), 'unit_price' => '180.00'],
                    ['product_id' => $products['oil']->id, 'quantity' => '20', 'unit_id' => $unit('Liter'), 'unit_price' => '190.00'],
                    ['product_id' => $products['sugar']->id, 'quantity' => '20', 'unit_id' => $unit('KG'), 'unit_price' => '65.00'],
                    ['product_id' => $products['shampoo']->id, 'quantity' => '10', 'unit_id' => $unit('Bottle'), 'unit_price' => '180.00'],
                    ['product_id' => $products['soap']->id, 'quantity' => '20', 'unit_id' => $unit('Piece'), 'unit_price' => '55.00'],
                    ['product_id' => $products['biscuits']->id, 'quantity' => '25', 'unit_id' => $unit('Pack'), 'unit_price' => '20.00'],
                    ['product_id' => $products['water']->id, 'quantity' => '50', 'unit_id' => $unit('Bottle'), 'unit_price' => '20.00'],
                    ['product_id' => $products['noodles']->id, 'quantity' => '4', 'unit_id' => $unit('Pack'), 'unit_price' => '25.00'],
                ],
                'payments' => [
                    [
                        'payment_method_id' => $method('Cash'),
                        'amount' => '15000.00',
                        'payment_date' => today()->toDateString(),
                    ],
                ],
            ]);

            app(CreateSale::class)->handle($shop, [
                'customer_id' => $customers['anita']->id,
                'sale_date' => today()->subDay()->toDateString(),
                'due_date' => today()->toDateString(),
                'lines' => [
                    ['product_id' => $products['noodles']->id, 'quantity' => '3', 'unit_id' => $unit('Pack'), 'unit_price' => '25.00'],
                    ['product_id' => $products['biscuits']->id, 'quantity' => '4', 'unit_id' => $unit('Pack'), 'unit_price' => '20.00'],
                ],
                'payments' => [
                    [
                        'payment_method_id' => $method('Cash'),
                        'amount' => '55.00',
                        'payment_date' => today()->subDay()->toDateString(),
                    ],
                ],
            ]);

            // Follow-up payments against the credit transactions above.
            app(RecordCustomerPayment::class)->handle($shop, [
                'customer_id' => $customers['ramesh']->id,
                'amount' => '300.00',
                'payment_method_id' => $method('Cash'),
                'payment_date' => today()->toDateString(),
                'note' => 'Partial settlement',
                'allocations' => [
                    ['sale_id' => $sale2->id, 'amount' => '300.00'],
                ],
            ]);

            app(RecordSupplierPayment::class)->handle($shop, [
                'supplier_id' => $suppliers['sharma']->id,
                'amount' => '500.00',
                'payment_method_id' => $method('Bank'),
                'payment_date' => today()->subDays(2)->toDateString(),
                'note' => 'Part payment',
                'allocations' => [
                    ['purchase_id' => $purchase2->id, 'amount' => '500.00'],
                ],
            ]);

            // Returns: one with a customer cash refund, one supplier cash
            // refund, and one that simply reduces the remaining payable.
            app(CreateSaleReturn::class)->handle($shop, [
                'sale_id' => $sale1->id,
                'return_date' => today()->toDateString(),
                'note' => 'Customer returned one packet',
                'refund_method_id' => $method('Cash'),
                'lines' => [
                    ['sale_line_id' => $sale1->lines()->firstOrFail()->id, 'quantity' => '1'],
                ],
            ]);

            app(CreatePurchaseReturn::class)->handle($shop, [
                'purchase_id' => $purchase1->id,
                'return_date' => today()->toDateString(),
                'note' => 'Damaged bottle returned to supplier',
                'refund_method_id' => $method('Bank'),
                'lines' => [
                    ['purchase_line_id' => $purchase1->lines()->firstOrFail()->id, 'quantity' => '1'],
                ],
            ]);

            app(CreatePurchaseReturn::class)->handle($shop, [
                'purchase_id' => $purchase2->id,
                'return_date' => today()->toDateString(),
                'note' => 'Two packets returned; adjusts payable',
                'lines' => [
                    ['purchase_line_id' => $purchase2->lines()->firstOrFail()->id, 'quantity' => '2'],
                ],
            ]);

            foreach ([
                ['Rent', '2500.00', today()->startOfMonth()->toDateString(), 'Monthly shop rent', 'Cash'],
                ['Electricity', '850.00', today()->subDays(5)->toDateString(), 'Electricity bill', 'Bank'],
                ['Salary/Wages', '3000.00', today()->subDays(3)->toDateString(), 'Assistant salary', 'Cash'],
                ['Internet/Phone', '600.00', today()->subDays(2)->toDateString(), 'Mobile and internet', 'Cash'],
                ['Transportation', '250.00', today()->subDay()->toDateString(), 'Goods delivery', 'Cash'],
            ] as [$categoryName, $amount, $date, $note, $paymentName]) {
                app(CreateExpense::class)->handle($shop, [
                    'expense_category_id' => $expenseCategory($categoryName),
                    'payment_method_id' => $method($paymentName),
                    'amount' => $amount,
                    'expense_date' => $date,
                    'note' => $note,
                ]);
            }
        });

        NotificationService::syncFor($user);

        $this->command?->info('Demo account ready: '.self::EMAIL.' / '.self::PASSWORD);
    }

    private function seedCategories(Shop $shop): void
    {
        foreach (['Groceries', 'Snacks & Biscuits', 'Beverages', 'Dairy', 'Personal Care', 'Household'] as $name) {
            $shop->categories()->firstOrCreate(['name' => $name]);
        }
    }

    /**
     * @return array<string, Product>
     */
    private function seedProducts(Shop $shop): array
    {
        $unit = fn (string $name): int => (int) $shop->units()->where('name', $name)->firstOrFail()->id;
        $category = fn (string $name): int => (int) $shop->categories()->where('name', $name)->firstOrFail()->id;

        $definitions = [
            'noodles' => ['NOOD-001', 'Noodles', 'Snacks & Biscuits', 'Pack', '25.00', '18.00', '120', '20'],
            'rice' => ['RICE-001', 'Basmati Rice', 'Groceries', 'KG', '180.00', '150.00', '40', '10'],
            'oil' => ['OIL-001', 'Cooking Oil', 'Groceries', 'Liter', '190.00', '160.00', '25', '8'],
            'biscuits' => ['BISC-001', 'Biscuits', 'Snacks & Biscuits', 'Pack', '20.00', '14.00', '150', '30'],
            'sugar' => ['SUG-001', 'Sugar', 'Groceries', 'KG', '65.00', '52.00', '35', '10'],
            'milk' => ['MILK-001', 'Milk', 'Dairy', 'Liter', '70.00', '58.00', '5', '15'],
            'tea' => ['TEA-001', 'Tea', 'Beverages', 'Pack', '85.00', '65.00', '18', '20'],
            'soap' => ['SOAP-001', 'Soap', 'Personal Care', 'Piece', '55.00', '40.00', '45', '12'],
            'shampoo' => ['SHAM-001', 'Shampoo', 'Personal Care', 'Bottle', '180.00', '135.00', '12', '6'],
            'water' => ['WAT-001', 'Mineral Water', 'Beverages', 'Bottle', '20.00', '12.00', '200', '50'],
            'matches' => ['MAT-001', 'Matchbox', 'Household', 'Box', '5.00', '3.00', '0', '5'],
        ];

        $products = [];

        foreach ($definitions as $key => [$code, $name, $categoryName, $unitName, $selling, $purchase, $opening, $threshold]) {
            $products[$key] = app(CreateProduct::class)->handle($shop, [
                'item_code' => $code,
                'name' => $name,
                'category_id' => $category($categoryName),
                'primary_unit_id' => $unit($unitName),
                'secondary_unit_id' => null,
                'conversion_rate' => null,
                'default_selling_price' => $selling,
                'default_purchase_price' => $purchase,
                'low_stock_threshold' => $threshold,
                'opening_stock' => $opening,
                'opening_unit_id' => $unit($unitName),
            ]);
        }

        return $products;
    }

    /**
     * @return array<string, Customer>
     */
    private function seedCustomers(Shop $shop): array
    {
        $definitions = [
            'ramesh' => ['Ramesh', '9841000001', 'Bagbazar, Kathmandu'],
            'sita' => ['Sita', '9841000002', 'New Road, Kathmandu'],
            'hari' => ['Hari', '9841000003', 'Thamel, Kathmandu'],
            'anita' => ['Anita', '9841000004', 'Patan, Lalitpur'],
        ];

        $customers = [];

        foreach ($definitions as $key => [$name, $phone, $address]) {
            $customers[$key] = $shop->customers()->create([
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'note' => 'Demo customer',
            ]);
        }

        return $customers;
    }

    /**
     * @return array<string, Supplier>
     */
    private function seedSuppliers(Shop $shop): array
    {
        $definitions = [
            'abc' => ['ABC Suppliers', '9851000001', 'Kalimati, Kathmandu'],
            'sharma' => ['Sharma Distributors', '9851000002', 'Baneshwor, Kathmandu'],
            'everest' => ['Everest Wholesale', '9851000003', 'Teku, Kathmandu'],
        ];

        $suppliers = [];

        foreach ($definitions as $key => [$name, $phone, $address]) {
            $suppliers[$key] = $shop->suppliers()->create([
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'note' => 'Demo supplier',
            ]);
        }

        return $suppliers;
    }
}
