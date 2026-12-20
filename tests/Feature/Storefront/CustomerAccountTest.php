<?php

namespace Tests\Feature\Storefront;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_account_pages_to_login(): void
    {
        $this->get(route('account.dashboard'))->assertRedirect(route('login'));
        $this->get(route('account.profile'))->assertRedirect(route('login'));
        $this->get(route('account.orders.index'))->assertRedirect(route('login'));
        $this->get(route('account.addresses.index'))->assertRedirect(route('login'));
    }

    public function test_homepage_shows_login_and_hides_admin_for_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Login')
            ->assertSee('href="'.route('login').'"', false)
            ->assertDontSee('href="'.route('admin.dashboard').'"', false)
            ->assertDontSee('>Admin</a>', false);
    }

    public function test_customer_navbar_links_to_account_and_orders(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('My Account')
            ->assertSee('href="'.route('account.dashboard').'"', false)
            ->assertSee('href="'.route('account.orders.index').'"', false)
            ->assertSee('Orders')
            ->assertDontSee('href="'.route('admin.dashboard').'"', false);
    }

    public function test_customer_dashboard_shows_recent_orders_and_default_address(): void
    {
        $user = User::factory()->create(['name' => 'Ada Shopper']);
        $address = CustomerAddress::factory()->default()->create([
            'user_id' => $user->id,
            'recipient_name' => 'Ada Home',
            'city' => 'Boston',
        ]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
        ]);
        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_name' => 'Classic Cotton Tee',
        ]);

        $this->actingAs($user)
            ->get(route('account.dashboard'))
            ->assertOk()
            ->assertSee('Hello, Ada Shopper')
            ->assertSee($order->reference)
            ->assertSee('Ada Home')
            ->assertSee('Boston')
            ->assertSee('Overview')
            ->assertSee('Orders')
            ->assertSee('Addresses')
            ->assertSee('Profile')
            ->assertDontSee('Coming Soon');
    }

    public function test_customer_can_update_profile_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Ada Shopper',
            'email' => 'ada@example.com',
            'password' => 'secret-pass',
        ]);

        $this->actingAs($user)
            ->put(route('account.profile.update'), [
                'name' => 'Ada Customer',
                'email' => 'ada.customer@example.com',
            ])
            ->assertRedirect(route('account.profile'));

        $this->assertSame('Ada Customer', $user->fresh()->name);
        $this->assertSame('ada.customer@example.com', $user->fresh()->email);

        $this->actingAs($user)
            ->from(route('account.profile'))
            ->put(route('account.password.update'), [
                'current_password' => 'secret-pass',
                'password' => 'new-secret-pass',
                'password_confirmation' => 'new-secret-pass',
            ])
            ->assertRedirect(route('account.profile'));

        $this->post(route('logout'));
        $this->post(route('login.store'), [
            'email' => 'ada.customer@example.com',
            'password' => 'new-secret-pass',
        ])->assertRedirect(route('account.dashboard'));
    }

    public function test_customer_can_create_edit_delete_and_default_addresses(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('account.addresses.store'), $this->addressFields([
                'recipient_name' => 'Ada Home',
                'city' => 'Boston',
            ]))
            ->assertRedirect(route('account.addresses.index'));

        $first = $user->addresses()->first();
        $this->assertTrue($first->is_default);
        $this->assertSame('Ada Home', $first->recipient_name);

        $this->actingAs($user)
            ->post(route('account.addresses.store'), $this->addressFields([
                'recipient_name' => 'Ada Office',
                'city' => 'Cambridge',
                'is_default' => '1',
            ]));

        $office = $user->addresses()->where('recipient_name', 'Ada Office')->first();
        $this->assertTrue($office->fresh()->is_default);
        $this->assertFalse($first->fresh()->is_default);

        $this->actingAs($user)
            ->put(route('account.addresses.update', $first), $this->addressFields([
                'recipient_name' => 'Ada Apartment',
                'city' => 'Somerville',
            ]))
            ->assertRedirect(route('account.addresses.index'));

        $this->assertSame('Ada Apartment', $first->fresh()->recipient_name);

        $this->actingAs($user)
            ->post(route('account.addresses.default', $first))
            ->assertRedirect(route('account.addresses.index'));

        $this->assertTrue($first->fresh()->is_default);
        $this->assertFalse($office->fresh()->is_default);

        $this->actingAs($user)
            ->delete(route('account.addresses.destroy', $office))
            ->assertRedirect(route('account.addresses.index'));

        $this->assertDatabaseMissing('customer_addresses', ['id' => $office->id]);
        $this->assertTrue($first->fresh()->is_default);
    }

    public function test_customer_cannot_manage_another_customers_address(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $address = CustomerAddress::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get(route('account.addresses.edit', $address))
            ->assertNotFound();

        $this->actingAs($other)
            ->put(route('account.addresses.update', $address), $this->addressFields())
            ->assertNotFound();

        $this->actingAs($other)
            ->delete(route('account.addresses.destroy', $address))
            ->assertNotFound();

        $this->assertDatabaseHas('customer_addresses', ['id' => $address->id]);
    }

    public function test_address_store_rejects_invalid_payload(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('account.addresses.create'))
            ->post(route('account.addresses.store'), [])
            ->assertRedirect(route('account.addresses.create'))
            ->assertSessionHasErrors(['recipient_name', 'phone', 'address_line', 'city', 'postal_code', 'country']);
    }

    public function test_customer_order_history_lists_own_orders_only(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $own = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
        ]);
        OrderItem::factory()->create([
            'order_id' => $own->id,
            'product_name' => 'Classic Cotton Tee',
        ]);
        $foreign = Order::factory()->create(['user_id' => $other->id]);
        $guest = Order::factory()->guest()->create([
            'customer_email' => $user->email,
        ]);

        $this->actingAs($user)
            ->get(route('account.orders.index'))
            ->assertOk()
            ->assertSee($own->reference)
            ->assertSee('Classic Cotton Tee')
            ->assertSee('View details')
            ->assertDontSee($foreign->reference)
            ->assertDontSee($guest->reference);

        $this->actingAs($user)
            ->get(route('account.orders.show', $own))
            ->assertOk()
            ->assertSee($own->reference)
            ->assertSee($own->shipping_address_line)
            ->assertSee('Continue shopping')
            ->assertSee('Placed')
            ->assertSee('Paid');

        $this->actingAs($user)
            ->get(route('account.orders.show', $foreign))
            ->assertNotFound();

        $this->actingAs($user)
            ->get(route('account.orders.show', $guest))
            ->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function addressFields(array $overrides = []): array
    {
        return array_merge([
            'recipient_name' => 'Ada Shopper',
            'phone' => '+15555550100',
            'address_line' => '10 Demo Street',
            'city' => 'Boston',
            'postal_code' => '02108',
            'country' => 'United States',
        ], $overrides);
    }
}
