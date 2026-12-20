<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_lists_customers_without_admins_or_guest_orders(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Store Admin',
            'email' => 'admin@example.com',
        ]);
        $customer = User::factory()->create([
            'name' => 'Ada Shopper',
            'email' => 'ada@example.com',
        ]);
        CustomerAddress::factory()->default()->create([
            'user_id' => $customer->id,
            'city' => 'Boston',
        ]);
        $own = Order::factory()->create([
            'user_id' => $customer->id,
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
            'total' => 36.00,
        ]);
        $guest = Order::factory()->guest()->create([
            'customer_email' => 'ada@example.com',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers'))
            ->assertOk()
            ->assertSee('Ada Shopper')
            ->assertSee('ada@example.com')
            ->assertSee('$36.00')
            ->assertDontSee('Store Admin');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers.show', $customer))
            ->assertOk()
            ->assertSee('Boston')
            ->assertSee($own->reference)
            ->assertDontSee($guest->reference);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers.show', $admin))
            ->assertNotFound();
    }

    public function test_customer_search_filters_by_email(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create(['name' => 'Ada', 'email' => 'ada@example.com']);
        User::factory()->create(['name' => 'Bea', 'email' => 'bea@example.com']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers', ['q' => 'bea@']))
            ->assertOk()
            ->assertSee('Bea')
            ->assertDontSee('Ada');
    }
}
