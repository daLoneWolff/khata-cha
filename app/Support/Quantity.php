<?php

namespace App\Support;

/**
 * Exact decimal arithmetic for inventory quantities (4 places).
 * Conversions always go through the product's own conversion rate.
 */
class Quantity
{
    public static function round(string $value, int $scale = 4): string
    {
        return Money::round($value, $scale);
    }

    /**
     * Convert an entered quantity to the product's primary (base) unit.
     * Primary unit: base = entered. Secondary: base = entered / rate.
     */
    public static function toBase(string $enteredQty, ?string $conversionRate, bool $isPrimaryUnit): string
    {
        if ($isPrimaryUnit || $conversionRate === null) {
            return self::round($enteredQty);
        }

        return self::round(bcdiv($enteredQty, $conversionRate, 8));
    }

    /**
     * Display helper: primary stock expressed in the secondary unit.
     */
    public static function toSecondary(string $baseQty, string $conversionRate): string
    {
        return self::round(bcmul($baseQty, $conversionRate, 8));
    }

    public static function add(string $a, string $b): string
    {
        return self::round(bcadd($a, $b, 8));
    }

    public static function sub(string $a, string $b): string
    {
        return self::round(bcsub($a, $b, 8));
    }

    public static function cmp(string $a, string $b): int
    {
        return bccomp(self::round($a), self::round($b), 4);
    }

    /**
     * Trim unnecessary trailing zeroes for display. '20.0000' -> '20'.
     */
    public static function trim(string|float|int|null $value): string
    {
        $s = (string) ($value ?? 0);
        if (str_contains($s, '.')) {
            $s = rtrim(rtrim($s, '0'), '.');
        }

        return $s === '' || $s === '-0' ? '0' : $s;
    }
}
