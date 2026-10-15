<?php

namespace App\Actions\Shops;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateShop
{
    public const DEFAULT_UNITS = [
        'Piece',
        'Pack',
        'Box',
        'Bottle',
        'Dozen',
        'KG',
        'Gram',
        'Liter',
        'ML',
        'Bag',
    ];

    public const DEFAULT_PAYMENT_METHODS = [
        'Cash',
        'Bank',
        'Other',
    ];

    public const DEFAULT_EXPENSE_CATEGORIES = [
        'Rent',
        'Electricity',
        'Water',
        'Internet/Phone',
        'Transportation',
        'Salary/Wages',
        'Packaging',
        'Repairs & Maintenance',
        'Office Supplies',
        'Cleaning',
        'Other',
    ];

    public function handle(User $user, string $name): Shop
    {
        return DB::transaction(function () use ($user, $name) {
            $shop = $user->shop()->create([
                'name' => $name,
            ]);

            foreach (self::DEFAULT_UNITS as $unit) {
                $shop->units()->create(['name' => $unit]);
            }

            foreach (self::DEFAULT_PAYMENT_METHODS as $method) {
                $shop->paymentMethods()->create(['name' => $method]);
            }

            foreach (self::DEFAULT_EXPENSE_CATEGORIES as $category) {
                $shop->expenseCategories()->create(['name' => $category]);
            }

            return $shop;
        });
    }
}
