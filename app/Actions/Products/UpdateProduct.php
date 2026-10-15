<?php

namespace App\Actions\Products;

use App\Models\Product;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UpdateProduct
{
    public function handle(Product $product, array $data): Product
    {
        $validated = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:500'],
            'category_id' => ['required', 'integer'],
            'primary_unit_id' => ['required', 'integer'],
            'secondary_unit_id' => ['nullable', 'integer', 'different:primary_unit_id'],
            'conversion_rate' => ['nullable', 'numeric', 'gt:0', 'required_with:secondary_unit_id'],
            'default_selling_price' => ['required', 'numeric', 'min:0'],
            'default_purchase_price' => ['required', 'numeric', 'min:0'],
            'low_stock_threshold' => ['required', 'numeric', 'min:0'],
        ])->validate();

        $shop = $product->shop;
        $shop->categories()->findOrFail($validated['category_id']);
        $shop->units()->findOrFail($validated['primary_unit_id']);
        if ($validated['secondary_unit_id']) {
            $shop->units()->findOrFail($validated['secondary_unit_id']);
        }

        $newRate = $validated['secondary_unit_id'] ? Quantity::round((string) $validated['conversion_rate']) : '';
        $oldRate = $product->conversion_rate !== null ? Quantity::round((string) $product->conversion_rate) : '';
        $unitsChanged = (int) $validated['primary_unit_id'] !== (int) $product->primary_unit_id
            || (int) ($validated['secondary_unit_id'] ?? 0) !== (int) ($product->secondary_unit_id ?? 0)
            || $newRate !== $oldRate;

        if ($unitsChanged && $product->stockMovements()->exists()) {
            throw ValidationException::forLockedUnits();
        }

        return DB::transaction(function () use ($product, $validated) {
            $product->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'image_path' => $validated['image_path'] ?? $product->image_path,
                'category_id' => $validated['category_id'],
                'primary_unit_id' => $validated['primary_unit_id'],
                'secondary_unit_id' => $validated['secondary_unit_id'] ?? null,
                'conversion_rate' => $validated['secondary_unit_id'] ? Quantity::round((string) $validated['conversion_rate']) : null,
                'default_selling_price' => Money::round((string) $validated['default_selling_price']),
                'default_purchase_price' => Money::round((string) $validated['default_purchase_price']),
                'low_stock_threshold' => Quantity::round((string) $validated['low_stock_threshold']),
            ]);

            return $product->refresh();
        });
    }
}
