<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case AwaitingShipment = 'awaiting_shipment';
    case Preparing = 'preparing';
    case Shipped = 'shipped';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';

    public function label(): string
    {
        return match ($this) {
            self::AwaitingShipment => 'Awaiting shipment',
            self::Preparing => 'Preparing',
            self::Shipped => 'Shipped',
            self::OutForDelivery => 'Out for delivery',
            self::Delivered => 'Delivered',
        };
    }

    public function next(): ?self
    {
        return match ($this) {
            self::AwaitingShipment => self::Preparing,
            self::Preparing => self::Shipped,
            self::Shipped => self::OutForDelivery,
            self::OutForDelivery => self::Delivered,
            self::Delivered => null,
        };
    }
}
