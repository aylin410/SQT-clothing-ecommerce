<?php

namespace App\Models;

use App\Services\Checkout\ShippingCalculator;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'store_name',
    'contact_email',
    'contact_phone',
    'store_address',
    'shipping_flat_fee',
    'free_shipping_threshold',
])]
class StoreSetting extends Model
{
    protected function casts(): array
    {
        return [
            'shipping_flat_fee' => 'decimal:2',
            'free_shipping_threshold' => 'decimal:2',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::defaults();
    }

    public static function defaults(): self
    {
        return new static([
            'store_name' => 'VELORA',
            'contact_email' => 'hello@velora.local',
            'contact_phone' => '',
            'store_address' => '',
            'shipping_flat_fee' => ShippingCalculator::FLAT_RATE,
            'free_shipping_threshold' => null,
        ]);
    }
}
