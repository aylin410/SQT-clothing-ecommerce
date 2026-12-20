<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_search_and_open_orders(): void
    {
        $admin = User::factory()->admin()->create();
        $guest = Order::factory()->guest()->create([
            'customer_name' => 'Guest Buyer',
            'customer_email' => 'guest@example.com',
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
        ]);
        $other = Order::factory()->create([
            'customer_name' => 'Other Person',
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee($guest->reference)
            ->assertSee('Guest')
            ->assertSee($other->reference)
            ->assertDontSee('Coming Soon');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders', ['q' => 'guest@example.com']))
            ->assertOk()
            ->assertSee($guest->reference)
            ->assertDontSee($other->reference);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders', ['status' => 'pending']))
            ->assertOk()
            ->assertSee($other->reference)
            ->assertDontSee($guest->reference);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.show', $guest))
            ->assertOk()
            ->assertSee($guest->shipping_address_line)
            ->assertSee('Guest checkout');
    }

    public function test_admin_can_fulfill_a_paid_order_and_customer_sees_the_status(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $customer->id,
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
        ]);
        OrderItem::factory()->create(['order_id' => $order->id]);

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.orders.status', $order), ['status' => 'fulfilled'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(OrderStatus::Fulfilled, $order->fresh()->status);

        $this->actingAs($customer)
            ->get(route('account.orders.show', $order))
            ->assertOk()
            ->assertSee('Fulfilled');
    }

    public function test_cancelling_a_paid_order_restores_stock_once_and_marks_refunded(): void
    {
        $admin = User::factory()->admin()->create();
        $variant = ProductVariant::factory()->create(['stock_quantity' => 3]);
        $order = Order::factory()->create([
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
        ]);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.orders.status', $order), ['status' => 'cancelled'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(5, $variant->fresh()->stock_quantity);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(PaymentStatus::Refunded, $order->fresh()->payment_status);

        $this->actingAs($admin, 'admin')
            ->patch(route('admin.orders.status', $order), ['status' => 'cancelled'])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHas('error');

        $this->assertSame(5, $variant->fresh()->stock_quantity);
    }

    public function test_customer_cannot_open_admin_orders(): void
    {
        $customer = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $customer->id]);

        $this->actingAs($customer)
            ->get(route('admin.orders'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($customer)
            ->get(route('admin.orders.show', $order))
            ->assertRedirect(route('admin.login'));
    }
}
