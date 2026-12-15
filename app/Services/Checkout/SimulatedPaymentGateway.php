<?php

namespace App\Services\Checkout;

use App\Enums\SimulatedPaymentMethod;
use App\Exceptions\CheckoutException;

class SimulatedPaymentGateway
{
    public function charge(SimulatedPaymentMethod $method, float $amount): void
    {
        if ($amount <= 0) {
            throw new CheckoutException('Unable to complete payment for this order.');
        }

        if ($method === SimulatedPaymentMethod::DemoDecline) {
            throw new CheckoutException('Simulated payment was declined. Your cart was not charged and no order was created.');
        }
    }
}
