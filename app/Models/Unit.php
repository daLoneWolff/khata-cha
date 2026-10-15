<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    protected $fillable = [
        'name',
        'symbol',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function primaryProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'primary_unit_id');
    }

    public function secondaryProducts(): HasMany
    {
        return $this->hasMany(Product::class, 'secondary_unit_id');
    }
}
