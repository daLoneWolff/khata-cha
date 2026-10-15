<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
        'note',
        'image_path',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function customerPayments(): HasMany
    {
        return $this->hasMany(CustomerPayment::class);
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Current receivable: outstanding across sales, net of later allocations.
     */
    public function receivableOutstanding(): string
    {
        $total = '0.00';
        foreach ($this->sales as $sale) {
            $total = \App\Support\Money::add($total, $sale->currentOutstanding());
        }

        return $total;
    }

    /**
     * Aggregate status: overdue wins if ANY sale with a balance is past due.
     */
    public function dueStatus(): string
    {
        $today = today()->toDateString();
        $hasDue = false;

        foreach ($this->sales as $sale) {
            if (\App\Support\Money::cmp($sale->currentOutstanding(), '0') <= 0) {
                continue;
            }
            if ($sale->due_date && $sale->due_date->toDateString() < $today) {
                return 'overdue';
            }
            $hasDue = true;
        }

        return $hasDue ? 'due' : 'none';
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials ?: '?';
    }
}
