<?php

namespace App\Actions\Products;

use App\Models\Product;
use App\Models\StockMovement;
use App\Support\Quantity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RecordStockAddition
{
    public function handle(Product $product, array $data): Product
    {
        $validated = Validator::make($data, [
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_id' => ['required', 'integer'],
            'addition_date' => ['required', 'date'],
            'remark' => ['nullable', 'string'],
        ])->validate();

        $shop = $product->shop->fresh();
        $unit = $shop->units()->findOrFail($validated['unit_id']);

        $isPrimary = (int) $unit->id === (int) $product->primary_unit_id;
        $isSecondary = $product->secondary_unit_id && (int) $unit->id === (int) $product->secondary_unit_id;

        if (! $isPrimary && ! $isSecondary) {
            throw ValidationException::forStockUnit();
        }

        $baseQty = Quantity::toBase((string) $validated['quantity'], $product->conversion_rate, $isPrimary);

        return DB::transaction(function () use ($shop, $product, $validated, $unit, $baseQty) {
            $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $locked->current_stock = Quantity::add((string) $locked->current_stock, $baseQty);
            $locked->save();

            $shop->stockMovements()->create([
                'product_id' => $locked->id,
                'movement_type' => StockMovement::TYPE_ADDITION,
                'quantity' => Quantity::round((string) $validated['quantity']),
                'unit_name_snapshot' => $unit->name,
                'base_quantity' => $baseQty,
                'movement_date' => $validated['addition_date'],
                'remark' => $validated['remark'] ?? null,
            ]);

            return $locked->refresh();
        });
    }
}
