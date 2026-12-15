<?php

namespace App\Services\Checkout;

use App\Models\StoreSetting;

class ShippingCalculator
{
    public const FLAT_RATE = 8.00;

    public const CURRENCY = 'USD';

    public function forSubtotal(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $settings = StoreSetting::current();
        $threshold = $settings->free_shipping_threshold;

        if ($threshold !== null && (float) $threshold > 0 && $subtotal >= (float) $threshold) {
            return 0.0;
        }

        return round((float) $settings->shipping_flat_fee, 2);
    }
}
