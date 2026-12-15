<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'reference',
    'placement_key',
    'status',
    'payment_status',
    'currency',
    'subtotal',
    'shipping_cost',
    'total',
    'customer_name',
    'customer_email',
    'shipping_name',
    'shipping_phone',
    'shipping_address_line',
    'shipping_city',
    'shipping_postal_code',
    'shipping_country',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isGuestOrder(): bool
    {
        return $this->user_id === null;
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
