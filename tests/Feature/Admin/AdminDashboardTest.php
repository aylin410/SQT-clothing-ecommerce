<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_real_paid_order_totals_and_ignores_cancelled(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();

        $paid = Order::factory()->create([
            'user_id' => $customer->id,
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
            'total' => 40.00,
        ]);
        OrderItem::factory()->create([
            'order_id' => $paid->id,
            'product_name' => 'Classic Cotton Tee',
            'quantity' => 2,
            'line_total' => 40.00,
        ]);

        Order::factory()->create([
            'status' => OrderStatus::Cancelled,
            'payment_status' => PaymentStatus::Refunded,
            'total' => 999.00,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('$40.00')
            ->assertSee($paid->reference)
            ->assertSee('Classic Cotton Tee')
            ->assertSee('Paid, non-cancelled orders')
            ->assertDontSee('Coming Soon');
    }

    public function test_empty_dashboard_does_not_invent_sales(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('No orders yet')
            ->assertSee('$0.00')
            ->assertDontSee('Coming Soon');
    }

    public function test_reports_page_uses_the_same_paid_revenue_as_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        Order::factory()->create([
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
            'total' => 40.00,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports'))
            ->assertOk()
            ->assertSee('$40.00')
            ->assertDontSee('Coming Soon');
    }
}
