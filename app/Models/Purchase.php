<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    public const STATUS_PAID = 'paid';

    public const STATUS_PARTIALLY_PAID = 'partially_paid';

    public const STATUS_UNPAID = 'unpaid';

    protected $fillable = [
        'supplier_id',
        'reference',
        'purchase_date',
        'subtotal',
        'total',
        'paid_amount',
        'outstanding_amount',
        'status',
        'due_date',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'outstanding_amount' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(PurchaseLine::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PurchasePayment::class);
    }

    public function supplierPaymentAllocations(): HasMany
    {
        return $this->hasMany(SupplierPaymentAllocation::class);
    }

    public function purchaseReturns(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class);
    }

    public function currentOutstanding(): string
    {
        $allocated = (string) $this->supplierPaymentAllocations()->sum('amount');
        $returned = (string) $this->purchaseReturns()->sum('total');
        $balance = \App\Support\Money::sub(\App\Support\Money::sub((string) $this->outstanding_amount, $allocated), $returned);

        return \App\Support\Money::cmp($balance, '0') < 0 ? '0.00' : $balance;
    }

    public function paidToDate(): string
    {
        $in = \App\Support\Money::add((string) $this->paid_amount, (string) $this->supplierPaymentAllocations()->sum('amount'));
        $refunded = '0.00';
        foreach ($this->purchaseReturns as $return) {
            if ($return->refund) {
                $refunded = \App\Support\Money::add($refunded, (string) $return->refund->amount);
            }
        }

        return \App\Support\Money::sub($in, $refunded);
    }

    public static function statusFor(string $total, string $paid): string
    {
        if (bccomp($paid, '0', 2) === 0) {
            return self::STATUS_UNPAID;
        }

        if (bccomp($paid, $total, 2) === 0) {
            return self::STATUS_PAID;
        }

        return self::STATUS_PARTIALLY_PAID;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'Paid',
            self::STATUS_PARTIALLY_PAID => 'Partially Paid',
            default => 'Unpaid',
        };
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'badge-success',
            self::STATUS_PARTIALLY_PAID => 'badge-warning',
            default => 'badge-danger',
        };
    }

    public function returnsTotal(): string
    {
        $returns = $this->relationLoaded('purchaseReturns') ? $this->purchaseReturns : $this->purchaseReturns()->get();
        $total = '0.00';
        foreach ($returns as $return) {
            $total = Money::add($total, (string) $return->total);
        }

        return $total;
    }

    public function netTotal(): string
    {
        return Money::sub((string) $this->total, $this->returnsTotal());
    }

    public function grossPaid(): string
    {
        return Money::add((string) $this->paid_amount, (string) $this->supplierPaymentAllocations()->sum('amount'));
    }

    public function liveStatus(): string
    {
        if (Money::cmp($this->returnsTotal(), '0') > 0 && Money::cmp($this->netTotal(), '0') === 0) {
            return 'returned';
        }

        $current = $this->currentOutstanding();

        if (Money::cmp($current, '0') === 0) {
            return self::STATUS_PAID;
        }

        if (Money::cmp($current, (string) $this->total) === 0) {
            return $this->status;
        }

        return self::STATUS_PARTIALLY_PAID;
    }

    public function liveStatusLabel(): string
    {
        return match ($this->liveStatus()) {
            self::STATUS_PAID => 'Paid',
            self::STATUS_PARTIALLY_PAID => 'Partially Paid',
            'returned' => 'Returned',
            default => 'Unpaid',
        };
    }

    public function liveStatusBadge(): string
    {
        return match ($this->liveStatus()) {
            self::STATUS_PAID => 'badge-success',
            self::STATUS_PARTIALLY_PAID => 'badge-warning',
            'returned' => 'badge-info',
            default => 'badge-danger',
        };
    }
}
