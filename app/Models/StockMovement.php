<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const TYPE_OPENING = 'OPENING';

    public const TYPE_ADDITION = 'ADDITION';

    public const TYPE_PURCHASE = 'PURCHASE';

    public const TYPE_SALE = 'SALE';

    public const TYPE_SALE_RETURN = 'SALE_RETURN';

    public const TYPE_PURCHASE_RETURN = 'PURCHASE_RETURN';

    protected $fillable = [
        'product_id',
        'movement_type',
        'quantity',
        'unit_name_snapshot',
        'base_quantity',
        'movement_date',
        'reference_type',
        'reference_id',
        'reference_label',
        'remark',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'base_quantity' => 'decimal:4',
            'movement_date' => 'date',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
