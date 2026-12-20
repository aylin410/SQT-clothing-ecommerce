<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminShipmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_filter_and_advance_eligible_shipments(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $awaiting = Order::factory()->paid()->create([
            'user_id' => $customer->id,
            'customer_name' => 'Ada Shopper',
            'shipping_city' => 'Boston',
            'reference' => 'VEL-SHIP-AWAIT',
        ]);
        Order::factory()->paid()->create([
            'shipment_status' => ShipmentStatus::Preparing,
            'customer_name' => 'Bea Packed',
            'reference' => 'VEL-SHIP-PREP',
        ]);
        Order::factory()->create([
            'status' => OrderStatus::Cancelled,
            'payment_status' => PaymentStatus::Refunded,
            'reference' => 'VEL-SHIP-CANCEL',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.shipments.index'))
            ->assertOk()
            ->assertSee('VEL-SHIP-AWAIT')
            ->assertSee('VEL-SHIP-PREP')
            ->assertDontSee('VEL-SHIP-CANCEL')
            ->assertSee('Shipping & Delivery');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.shipments.index', ['status' => ShipmentStatus::Preparing->value]))
            ->assertOk()
            ->assertSee('VEL-SHIP-PREP')
            ->assertDontSee('VEL-SHIP-AWAIT');

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.shipments.update', $awaiting), [
                'action' => 'details',
                'shipping_carrier' => 'VELORA Demo Carrier',
                'tracking_number' => 'DEMO-TRACK-1',
                'estimated_delivery_date' => now()->addDays(3)->toDateString(),
            ])
            ->assertRedirect(route('admin.shipments.show', $awaiting));

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.shipments.update', $awaiting), [
                'action' => 'advance',
                'shipment_status' => ShipmentStatus::Preparing->value,
            ])
            ->assertRedirect();

        $this->assertSame(ShipmentStatus::Preparing, $awaiting->fresh()->shipment_status);
        $this->assertSame('DEMO-TRACK-1', $awaiting->fresh()->tracking_number);
        $this->assertSame(OrderStatus::Paid, $awaiting->fresh()->status);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.shipments.show', $awaiting))
            ->patch(route('admin.shipments.update', $awaiting), [
                'action' => 'advance',
                'shipment_status' => ShipmentStatus::Delivered->value,
            ])
            ->assertRedirect(route('admin.shipments.show', $awaiting))
            ->assertSessionHas('error');

        $this->assertSame(ShipmentStatus::Preparing, $awaiting->fresh()->shipment_status);
    }

    public function test_marking_delivered_fulfills_paid_order_and_shows_on_account(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $order = Order::factory()->paid()->create([
            'user_id' => $customer->id,
            'shipment_status' => ShipmentStatus::OutForDelivery,
        ]);

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.shipments.update', $order), [
                'action' => 'advance',
                'shipment_status' => ShipmentStatus::Delivered->value,
            ])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame(ShipmentStatus::Delivered, $order->shipment_status);
        $this->assertSame(OrderStatus::Fulfilled, $order->status);
        $this->assertNotNull($order->delivered_at);

        $this->actingAs($customer)
            ->get(route('account.orders.show', $order))
            ->assertOk()
            ->assertSee('Delivered')
            ->assertSee('Shipment');
    }

    public function test_cancelled_order_cannot_be_managed_as_shipment(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create([
            'status' => OrderStatus::Cancelled,
            'payment_status' => PaymentStatus::Refunded,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.shipments.show', $order))
            ->assertNotFound();
    }
}
