<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'item_code',
        'name',
        'description',
        'image_path',
        'primary_unit_id',
        'secondary_unit_id',
        'conversion_rate',
        'default_selling_price',
        'default_purchase_price',
        'low_stock_threshold',
    ];

    protected function casts(): array
    {
        return [
            'conversion_rate' => 'decimal:4',
            'current_stock' => 'decimal:4',
            'default_selling_price' => 'decimal:2',
            'default_purchase_price' => 'decimal:2',
            'low_stock_threshold' => 'decimal:4',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function primaryUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'primary_unit_id');
    }

    public function secondaryUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'secondary_unit_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleLines(): HasMany
    {
        return $this->hasMany(SaleLine::class);
    }

    public function purchaseLines(): HasMany
    {
        return $this->hasMany(PurchaseLine::class);
    }

    public function stockStatus(): string
    {
        $stock = (string) $this->current_stock;
        $threshold = (string) $this->low_stock_threshold;

        if (bccomp($stock, '0', 4) === 0) {
            return 'out_of_stock';
        }

        if (bccomp($stock, $threshold, 4) <= 0) {
            return 'low_stock';
        }

        return 'in_stock';
    }
}
