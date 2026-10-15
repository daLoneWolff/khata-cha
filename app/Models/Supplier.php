<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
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

    public function supplierPayments(): HasMany
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function payableOutstanding(): string
    {
        $total = '0.00';
        foreach ($this->purchases as $purchase) {
            $total = \App\Support\Money::add($total, $purchase->currentOutstanding());
        }

        return $total;
    }

    public function dueStatus(): string
    {
        $today = today()->toDateString();
        $hasDue = false;

        foreach ($this->purchases as $purchase) {
            if (\App\Support\Money::cmp($purchase->currentOutstanding(), '0') <= 0) {
                continue;
            }
            if ($purchase->due_date && $purchase->due_date->toDateString() < $today) {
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
