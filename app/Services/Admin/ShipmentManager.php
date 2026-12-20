<?php

namespace App\Services\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Models\ShipmentEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ShipmentManager
{
    public function isEligible(Order $order): bool
    {
        return $order->payment_status === PaymentStatus::Paid
            && $order->status !== OrderStatus::Cancelled;
    }

    public function current(Order $order): ?ShipmentStatus
    {
        if (! $this->isEligible($order)) {
            return null;
        }

        return $order->shipment_status ?? ShipmentStatus::AwaitingShipment;
    }

    /**
     * @return list<ShipmentStatus>
     */
    public function allowedNext(Order $order): array
    {
        $current = $this->current($order);

        if ($current === null) {
            return [];
        }

        $next = $current->next();

        return $next === null ? [] : [$next];
    }

    /**
     * @param  array{carrier?: ?string, tracking_number?: ?string, estimated_delivery_date?: ?string}  $details
     */
    public function updateDetails(Order $order, array $details): Order
    {
        if (! $this->isEligible($order)) {
            throw new CheckoutException('This order is not eligible for shipment updates.');
        }

        $order->shipping_carrier = $details['carrier'] ?? $order->shipping_carrier;
        $order->tracking_number = $details['tracking_number'] ?? $order->tracking_number;
        $order->estimated_delivery_date = $details['estimated_delivery_date'] ?? $order->estimated_delivery_date;
        $order->save();

        return $order;
    }

    public function advance(Order $order, ShipmentStatus $next, User $admin): Order
    {
        if (! in_array($next, $this->allowedNext($order), true)) {
            throw new CheckoutException('This shipment cannot move to that status.');
        }

        return DB::transaction(function () use ($order, $next, $admin): Order {
            /** @var Order $locked */
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! $this->isEligible($locked) || ! in_array($next, $this->allowedNext($locked), true)) {
                throw new CheckoutException('This shipment cannot move to that status.');
            }

            $from = $this->current($locked);

            $locked->shipment_status = $next;

            if ($next === ShipmentStatus::Shipped && $locked->shipped_at === null) {
                $locked->shipped_at = now();
            }

            if ($next === ShipmentStatus::Delivered && $locked->delivered_at === null) {
                $locked->delivered_at = now();
            }

            $locked->save();

            ShipmentEvent::query()->create([
                'order_id' => $locked->id,
                'user_id' => $admin->id,
                'from_status' => $from,
                'to_status' => $next,
                'note' => null,
            ]);

            if ($next === ShipmentStatus::Delivered && $locked->status === OrderStatus::Paid) {
                app(OrderFulfillment::class)->transition($locked, OrderStatus::Fulfilled);
            }

            return $locked->fresh() ?? $locked;
        });
    }
}
