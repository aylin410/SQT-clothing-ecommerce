<?php

namespace App\Services\Checkout;

class TaxCalculator
{
    public const RATE = 0.08;

    public function forSubtotal(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        return round($subtotal * self::RATE, 2);
    }
}
