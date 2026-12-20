<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 20, 400);
        $shippingCost = 8.00;
        $name = fake()->name();

        return [
            'user_id' => User::factory(),
            'reference' => 'VEL-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'placement_key' => bin2hex(random_bytes(32)),
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'currency' => 'USD',
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => round($subtotal + $shippingCost, 2),
            'customer_name' => $name,
            'customer_email' => fake()->unique()->safeEmail(),
            'shipping_name' => $name,
            'shipping_phone' => fake()->numerify('+1##########'),
            'shipping_address_line' => fake()->streetAddress(),
            'shipping_city' => fake()->city(),
            'shipping_postal_code' => fake()->postcode(),
            'shipping_country' => 'United States',
        ];
    }

    public function guest(): static
    {
        return $this->state(fn (): array => [
            'user_id' => null,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (): array => [
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
            'shipment_status' => ShipmentStatus::AwaitingShipment,
        ]);
    }
}
