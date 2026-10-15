<?php

namespace App\Support;

/**
 * Exact decimal arithmetic for money. Never use PHP floats here.
 * All values are decimal strings; results are rounded half-up to 2 places.
 */
class Money
{
    public static function round(string $value, int $scale = 2): string
    {
        $sign = '';
        $value = trim($value);
        if (str_starts_with($value, '-')) {
            $sign = '-';
            $value = substr($value, 1);
        } elseif (str_starts_with($value, '+')) {
            $value = substr($value, 1);
        }

        $shifted = bcmul($value === '' ? '0' : $value, bcpow('10', (string) ($scale + 1)), 0);
        $last = (int) bcmod($shifted, '10');
        $base = bcdiv($shifted, '10', 0);
        if ($last >= 5) {
            $base = bcadd($base, '1');
        }
        $base = str_pad($base, $scale + 1, '0', STR_PAD_LEFT);

        if ($scale > 0) {
            $result = substr($base, 0, -$scale).'.'.substr($base, -$scale);
            [$int, $dec] = explode('.', $result);
            $int = ltrim($int, '0');
            $result = ($int === '' ? '0' : $int).'.'.$dec;
        } else {
            $result = ltrim($base, '0');
            $result = $result === '' ? '0' : $result;
        }

        $zero = $scale > 0 ? '0.'.str_repeat('0', $scale) : '0';
        if ($result === $zero) {
            return $zero;
        }

        return $sign.$result;
    }

    public static function add(string $a, string $b): string
    {
        return self::round(bcadd($a, $b, 6));
    }

    public static function sub(string $a, string $b): string
    {
        return self::round(bcsub($a, $b, 6));
    }

    public static function mul(string $a, string $b): string
    {
        return self::round(bcmul($a, $b, 6));
    }

    public static function cmp(string $a, string $b): int
    {
        return bccomp(self::round($a), self::round($b), 2);
    }
}
