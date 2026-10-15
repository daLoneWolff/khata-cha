<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseLine extends Model
{
    protected $fillable = [
        'product_id',
        'product_name_snapshot',
        'unit_name_snapshot',
        'conversion_rate_snapshot',
        'quantity',
        'base_quantity',
        'unit_price',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'conversion_rate_snapshot' => 'decimal:4',
            'quantity' => 'decimal:4',
            'base_quantity' => 'decimal:4',
            'unit_price' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
