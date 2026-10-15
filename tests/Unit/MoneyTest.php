<?php

namespace Tests\Unit;

use App\Support\Money;
use App\Support\Quantity;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_money_rounds_half_up(): void
    {
        $this->assertSame('10.13', Money::round('10.125'));
        $this->assertSame('10.12', Money::round('10.124'));
        $this->assertSame('33.33', Money::round('33.333333'));
        $this->assertSame('2500.00', Money::round('2500'));
    }

    public function test_money_arithmetic_stays_decimal(): void
    {
        $this->assertSame('350.00', Money::add('200', '150'));
        $this->assertSame('5000.00', Money::sub('8000', '3000'));
        $this->assertSame('500.00', Money::mul('10', '50'));
        $this->assertSame(0, Money::cmp('100.00', '100'));
        $this->assertSame(-1, Money::cmp('99.99', '100'));
    }

    public function test_quantity_conversion_uses_product_rate(): void
    {
        $this->assertSame('0.2000', Quantity::toBase('10', '50', false));
        $this->assertSame('10.0000', Quantity::toBase('10', '50', true));
        $this->assertSame('990.0000', Quantity::toSecondary('19.8', '50'));
        $this->assertSame('0.3333', Quantity::toBase('1', '3', false));
    }
}
