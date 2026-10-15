<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    public const STATUS_PAID = 'paid';

    public const STATUS_PARTIALLY_PAID = 'partially_paid';

    public const STATUS_UNPAID = 'unpaid';

    protected $fillable = [
        'customer_id',
        'reference',
        'sale_date',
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
            'sale_date' => 'date',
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

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(SaleLine::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class);
    }

    public function customerPaymentAllocations(): HasMany
    {
        return $this->hasMany(CustomerPaymentAllocation::class);
    }

    public function saleReturns(): HasMany
    {
        return $this->hasMany(SaleReturn::class);
    }

    /**
     * Outstanding at completion minus later standalone payment allocations
     * and sale returns (returns eat receivable first; any excess becomes a
     * cash refund, so this never goes negative). Derived, never stored.
     */
    public function currentOutstanding(): string
    {
        $allocated = (string) $this->customerPaymentAllocations()->sum('amount');
        $returned = (string) $this->saleReturns()->sum('total');
        $balance = \App\Support\Money::sub(\App\Support\Money::sub((string) $this->outstanding_amount, $allocated), $returned);

        return \App\Support\Money::cmp($balance, '0') < 0 ? '0.00' : $balance;
    }

    /**
     * Net paid to date: at-completion payments + later allocations,
     * minus cash refunded on returns.
     */
    public function paidToDate(): string
    {
        $in = \App\Support\Money::add((string) $this->paid_amount, (string) $this->customerPaymentAllocations()->sum('amount'));
        $refunded = '0.00';
        foreach ($this->saleReturns as $return) {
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
        $returns = $this->relationLoaded('saleReturns') ? $this->saleReturns : $this->saleReturns()->get();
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

    /**
     * Gross receipts: at-completion payments plus later allocations,
     * before refunds. History of money in.
     */
    public function grossPaid(): string
    {
        return Money::add((string) $this->paid_amount, (string) $this->customerPaymentAllocations()->sum('amount'));
    }

    /**
     * Live status derived from later payment allocations and returns.
     * The stored status stays frozen as history; this reflects reality.
     */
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
