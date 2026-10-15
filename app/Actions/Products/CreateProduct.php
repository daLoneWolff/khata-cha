<?php

namespace App\Actions\Products;

use App\Models\Product;
use App\Models\Shop;
use App\Models\StockMovement;
use App\Support\Money;
use App\Support\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreateProduct
{
    public function handle(Shop $shop, array $data): Product
    {
        $validated = Validator::make($data, [
            'item_code' => ['required', 'string', 'max:100'],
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
            'opening_stock' => ['required', 'numeric', 'min:0'],
            'opening_unit_id' => ['required', 'integer'],
        ])->validate();

        if (Product::where('shop_id', $shop->id)->where('item_code', $validated['item_code'])->exists()) {
            throw ValidationException::forItemCode($validated['item_code']);
        }

        $category = $shop->categories()->findOrFail($validated['category_id']);
        $primaryUnit = $shop->units()->findOrFail($validated['primary_unit_id']);
        $secondaryUnit = $validated['secondary_unit_id']
            ? $shop->units()->findOrFail($validated['secondary_unit_id'])
            : null;

        if (! in_array($validated['opening_unit_id'], [$primaryUnit->id, $secondaryUnit?->id], false)) {
            throw ValidationException::forOpeningUnit();
        }

        return DB::transaction(function () use ($shop, $validated, $category, $primaryUnit, $secondaryUnit) {
            $product = $shop->products()->create([
                'category_id' => $category->id,
                'item_code' => $validated['item_code'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'image_path' => $validated['image_path'] ?? null,
                'primary_unit_id' => $primaryUnit->id,
                'secondary_unit_id' => $secondaryUnit?->id,
                'conversion_rate' => $secondaryUnit ? Quantity::round((string) $validated['conversion_rate']) : null,
                'default_selling_price' => Money::round((string) $validated['default_selling_price']),
                'default_purchase_price' => Money::round((string) $validated['default_purchase_price']),
                'low_stock_threshold' => Quantity::round((string) $validated['low_stock_threshold']),
            ]);

            $isPrimary = (int) $validated['opening_unit_id'] === $primaryUnit->id;
            $openingUnit = $isPrimary ? $primaryUnit : $secondaryUnit;
            $baseQty = Quantity::toBase(
                (string) $validated['opening_stock'],
                $product->conversion_rate,
                $isPrimary
            );

            $product->current_stock = $baseQty;
            $product->save();

            $shop->stockMovements()->create([
                'product_id' => $product->id,
                'movement_type' => StockMovement::TYPE_OPENING,
                'quantity' => Quantity::round((string) $validated['opening_stock']),
                'unit_name_snapshot' => $openingUnit->name,
                'base_quantity' => $baseQty,
                'movement_date' => today()->toDateString(),
            ]);

            return $product;
        });
    }
}
