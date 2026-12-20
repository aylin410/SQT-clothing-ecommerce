<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_summary_cards_and_filters_use_registered_customers(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Store Admin']);
        $withOrder = User::factory()->create([
            'name' => 'Ada Shopper',
            'created_at' => now()->subDays(5),
        ]);
        $withoutOrder = User::factory()->create([
            'name' => 'Bea Browser',
            'created_at' => now()->subDays(5),
        ]);
        $today = User::factory()->create([
            'name' => 'Cara Today',
            'created_at' => now()->timezone(config('app.timezone')),
        ]);
        User::factory()->create([
            'name' => 'Old Account',
            'created_at' => now()->subDay(),
        ]);
        Order::factory()->create([
            'user_id' => $withOrder->id,
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
            'total' => 42.00,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers'))
            ->assertOk()
            ->assertSee('Users')
            ->assertSee('Total Registered Users')
            ->assertSee('Ada Shopper')
            ->assertSee('Bea Browser')
            ->assertSee('Cara Today')
            ->assertDontSee('Store Admin')
            ->assertSee('$42.00');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers', ['filter' => 'today']))
            ->assertOk()
            ->assertSee('Cara Today')
            ->assertDontSee('Ada Shopper');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers', ['filter' => 'with_orders']))
            ->assertOk()
            ->assertSee('Ada Shopper')
            ->assertDontSee('Bea Browser');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.customers', ['filter' => 'without_orders']))
            ->assertOk()
            ->assertSee('Bea Browser')
            ->assertDontSee('Ada Shopper');
    }
}
