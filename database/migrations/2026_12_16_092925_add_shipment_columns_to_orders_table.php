<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipment_status')->nullable()->after('payment_status');
            $table->string('shipping_carrier')->nullable()->after('shipping_country');
            $table->string('tracking_number')->nullable()->after('shipping_carrier');
            $table->date('estimated_delivery_date')->nullable()->after('tracking_number');
            $table->timestamp('shipped_at')->nullable()->after('estimated_delivery_date');
            $table->timestamp('delivered_at')->nullable()->after('shipped_at');
            $table->index('shipment_status');
        });

        DB::table('orders')
            ->where('payment_status', PaymentStatus::Paid->value)
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->where('status', '!=', OrderStatus::Fulfilled->value)
            ->whereNull('shipment_status')
            ->update(['shipment_status' => ShipmentStatus::AwaitingShipment->value]);

        DB::table('orders')
            ->where('status', OrderStatus::Fulfilled->value)
            ->whereNull('shipment_status')
            ->update(['shipment_status' => ShipmentStatus::Delivered->value]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['shipment_status']);
            $table->dropColumn([
                'shipment_status',
                'shipping_carrier',
                'tracking_number',
                'estimated_delivery_date',
                'shipped_at',
                'delivered_at',
            ]);
        });
    }
};
