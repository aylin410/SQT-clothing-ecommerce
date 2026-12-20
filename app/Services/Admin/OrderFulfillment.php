<?php

namespace App\Services\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class OrderFulfillment
{
    /**
     * @return list<OrderStatus>
     */
    public function allowedTransitions(Order $order): array
    {
        return match ($order->status) {
            OrderStatus::Pending => [OrderStatus::Paid, OrderStatus::Cancelled],
            OrderStatus::Paid => [OrderStatus::Fulfilled, OrderStatus::Cancelled],
            default => [],
        };
    }

    public function transition(Order $order, OrderStatus $next): Order
    {
        if (! in_array($next, $this->allowedTransitions($order), true)) {
            throw new CheckoutException('This order cannot move to that status.');
        }

        return DB::transaction(function () use ($order, $next): Order {
            /** @var Order $locked */
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($next, $this->allowedTransitions($locked), true)) {
                throw new CheckoutException('This order cannot move to that status.');
            }

            if ($next === OrderStatus::Cancelled) {
                $this->restoreStockOnce($locked);
                if ($locked->payment_status === PaymentStatus::Paid) {
                    $locked->payment_status = PaymentStatus::Refunded;
                }
                $locked->shipment_status = null;
            }

            if ($next === OrderStatus::Paid && $locked->payment_status === PaymentStatus::Unpaid) {
                $locked->payment_status = PaymentStatus::Paid;
            }

            $locked->status = $next;

            if ($next === OrderStatus::Fulfilled && $locked->shipment_status !== ShipmentStatus::Delivered) {
                $locked->shipment_status = ShipmentStatus::Delivered;
            }

            $locked->save();

            return $locked;
        });
    }

    private function restoreStockOnce(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            if ($item->product_variant_id === null) {
                continue;
            }

            $variant = ProductVariant::query()->whereKey($item->product_variant_id)->lockForUpdate()->first();

            if ($variant === null) {
                continue;
            }

            $variant->increment('stock_quantity', $item->quantity);
        }
    }
}
