<?php

namespace App\Actions\Products;

use Illuminate\Validation\ValidationException as BaseValidationException;

class ValidationException extends BaseValidationException
{
    public static function forItemCode(string $code): self
    {
        return static::withMessages([
            'item_code' => "Item code {$code} is already used by another product in this shop.",
        ]);
    }

    public static function forOpeningUnit(): self
    {
        return static::withMessages([
            'opening_unit_id' => 'Opening stock unit must be the primary or secondary unit of this product.',
        ]);
    }

    public static function forLockedUnits(): self
    {
        return static::withMessages([
            'primary_unit_id' => 'Unit structure cannot be changed because this product already has stock history.',
        ]);
    }

    public static function forStockUnit(): self
    {
        return static::withMessages([
            'unit_id' => 'Quantity unit must be the primary or secondary unit of this product.',
        ]);
    }

    public static function forInsufficientStock(string $product, string $available): self
    {
        return static::withMessages([
            'quantity' => "Insufficient stock for {$product}. Available: {$available}.",
        ]);
    }
}
