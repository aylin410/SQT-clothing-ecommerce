<?php

namespace Tests\Feature\Storefront;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Color;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use App\Services\Cart\SessionCart;
use App\Services\Checkout\CheckoutSession;
use App\Services\Checkout\ShippingCalculator;
use App\Services\Checkout\TaxCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class PlaceOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_customer_can_place_an_order_using_a_saved_address(): void
    {
        $user = User::factory()->create();
        $address = CustomerAddress::factory()->default()->create([
            'user_id' => $user->id,
            'recipient_name' => 'Ada Home',
            'phone' => '+15555550999',
            'address_line' => '88 Beacon Street',
            'city' => 'Boston',
            'postal_code' => '02108',
            'country' => 'United States',
        ]);
        $variant = $this->makeVariant(stock: 5);

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ]);
        $this->actingAs($user)->get(route('checkout'))->assertOk()->assertSee('88 Beacon Street');

        $this->actingAs($user)
            ->post(route('checkout.store'), $this->orderFields([
                'saved_address_id' => $address->id,
                'shipping_name' => 'Ignored',
                'shipping_address_line' => 'Ignored',
            ]))
            ->assertRedirect();

        $order = Order::query()->first();
        $this->assertSame('Ada Home', $order->shipping_name);
        $this->assertSame('88 Beacon Street', $order->shipping_address_line);
        $this->assertSame('+15555550999', $order->shipping_phone);
        $this->assertSame($user->id, $order->user_id);
    }

    public function test_authenticated_customer_can_place_an_order(): void
    {
        $user = User::factory()->create();
        $variant = $this->makeVariant(stock: 5);

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 2,
            ]);

        $this->actingAs($user)->get(route('checkout'))->assertOk();

        $this->actingAs($user)
            ->post(route('checkout.store'), $this->orderFields())
            ->assertRedirect();

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame('80.00', $order->subtotal);
        $this->assertSame(number_format(ShippingCalculator::FLAT_RATE, 2, '.', ''), $order->shipping_cost);
        $tax = app(TaxCalculator::class)->forSubtotal(80);
        $this->assertSame(number_format(80 + ShippingCalculator::FLAT_RATE + $tax, 2, '.', ''), $order->total);
        $this->assertSame(3, $variant->fresh()->stock_quantity);
        $this->assertNull(session(SessionCart::SESSION_KEY));
        $this->assertSame($order->id, session(CheckoutSession::CONFIRMED_ORDER_ID));

        $this->actingAs($user)
            ->get(route('checkout.confirmation', $order))
            ->assertOk()
            ->assertSee($order->reference)
            ->assertSee('Classic Cotton Tee')
            ->assertSee('Ada Shopper');
    }

    public function test_guest_can_place_an_order_without_creating_an_account(): void
    {
        User::factory()->create(['email' => 'guest@example.com']);
        $variant = $this->makeVariant();

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $this->get(route('checkout'))->assertOk();

        $this->post(route('checkout.store'), $this->orderFields([
            'customer_email' => 'guest@example.com',
        ]))->assertRedirect();

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
        $order = Order::query()->first();
        $this->assertNull($order->user_id);
        $this->assertTrue($order->isGuestOrder());
        $this->assertSame('guest@example.com', $order->customer_email);
        $this->assertFalse(User::query()->first()->orders->contains($order));
        $this->assertSame(4, $variant->fresh()->stock_quantity);
    }

    public function test_multiple_item_order_deducts_stock_and_snapshots_lines(): void
    {
        $first = $this->makeVariant(stock: 4, sku: 'VEL-TEE-BLK-M');
        $second = $this->makeVariant(
            stock: 6,
            sku: 'VEL-TEE-WHT-L',
            name: 'Oxford Shirt',
            price: 64.00,
            size: 'L',
            color: 'White',
        );

        $this->post(route('cart.items.store'), ['product_variant_id' => $first->id, 'quantity' => 1]);
        $this->post(route('cart.items.store'), ['product_variant_id' => $second->id, 'quantity' => 2]);
        $this->get(route('checkout'))->assertOk();
        $this->post(route('checkout.store'), $this->orderFields())->assertRedirect();

        $order = Order::query()->with('items')->first();
        $this->assertCount(2, $order->items);
        $this->assertSame('168.00', $order->subtotal);
        $this->assertSame(3, $first->fresh()->stock_quantity);
        $this->assertSame(4, $second->fresh()->stock_quantity);

        $first->product->update(['name' => 'Renamed']);
        $this->assertSame('Classic Cotton Tee', $order->items->firstWhere('sku', 'VEL-TEE-BLK-M')->product_name);
    }

    public function test_invalid_contact_information_is_rejected(): void
    {
        $variant = $this->makeVariant();
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();

        $this->from(route('checkout'))
            ->post(route('checkout.store'), $this->orderFields([
                'customer_email' => 'not-an-email',
                'customer_name' => '',
            ]))
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors(['customer_email', 'customer_name']);

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_simulated_payment_decline_preserves_cart_and_stock(): void
    {
        $variant = $this->makeVariant(stock: 3);
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();

        $this->from(route('checkout'))
            ->post(route('checkout.store'), $this->orderFields([
                'payment_method' => 'demo_decline',
            ]))
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(3, $variant->fresh()->stock_quantity);
        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_insufficient_stock_at_submission_is_rejected(): void
    {
        $variant = $this->makeVariant(stock: 2);
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 2]);
        $this->get(route('checkout'))->assertOk();
        $variant->update(['stock_quantity' => 1]);

        $this->from(route('checkout'))
            ->post(route('checkout.store'), $this->orderFields())
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $variant->fresh()->stock_quantity);
        $this->assertSame(2, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_inactive_variant_at_submission_is_rejected(): void
    {
        $variant = $this->makeVariant();
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();
        $variant->update(['is_active' => false]);

        $this->from(route('checkout'))
            ->post(route('checkout.store'), $this->orderFields())
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_deleted_variant_at_submission_is_rejected(): void
    {
        $variant = $this->makeVariant();
        $variantId = $variant->id;
        $this->post(route('cart.items.store'), ['product_variant_id' => $variantId, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();
        $variant->delete();

        $this->from(route('checkout'))
            ->post(route('checkout.store'), $this->orderFields())
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_price_change_between_display_and_submission_requires_review(): void
    {
        $variant = $this->makeVariant();
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();
        $variant->product->update(['base_price' => 99.00]);

        $this->from(route('checkout'))
            ->post(route('checkout.store'), $this->orderFields())
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $variant->fresh()->stock_quantity);
        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_persistence_failure_rolls_back_stock_and_keeps_the_cart(): void
    {
        $variant = $this->makeVariant(stock: 4);
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();

        Order::creating(function (): void {
            throw new RuntimeException('forced persistence failure');
        });

        $this->from(route('checkout'))
            ->post(route('checkout.store'), $this->orderFields())
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertSame(4, $variant->fresh()->stock_quantity);
        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_duplicate_submission_does_not_create_a_second_order(): void
    {
        $variant = $this->makeVariant(stock: 5);
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();
        $fields = $this->orderFields();

        $this->post(route('checkout.store'), $fields)->assertRedirect();
        $first = Order::query()->first();

        $this->post(route('checkout.store'), $fields)
            ->assertRedirect(route('checkout.confirmation', $first));

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(4, $variant->fresh()->stock_quantity);
    }

    public function test_client_tampering_cannot_set_ownership_price_or_status(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $variant = $this->makeVariant();

        $this->actingAs($user)->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $this->actingAs($user)->get(route('checkout'))->assertOk();

        $this->actingAs($user)->post(route('checkout.store'), $this->orderFields([
            'user_id' => $other->id,
            'total' => '0.01',
            'status' => 'cancelled',
            'payment_status' => 'failed',
        ]))->assertRedirect();

        $order = Order::query()->first();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame('40.00', $order->subtotal);
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
    }

    public function test_admin_storefront_order_is_recorded_as_a_guest_order(): void
    {
        $admin = User::factory()->admin()->create();
        $variant = $this->makeVariant();

        $this->actingAs($admin, 'admin')->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $this->actingAs($admin, 'admin')->get(route('checkout'))->assertOk();

        $this->actingAs($admin, 'admin')
            ->post(route('checkout.store'), $this->orderFields())
            ->assertRedirect();

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertNull($order->user_id);
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertTrue($admin->fresh()->isAdmin());

        $this->actingAs($admin, 'admin')
            ->get(route('checkout.confirmation', $order))
            ->assertOk();
    }

    public function test_guest_confirmation_is_bound_to_the_originating_session(): void
    {
        $variant = $this->makeVariant();
        $this->post(route('cart.items.store'), ['product_variant_id' => $variant->id, 'quantity' => 1]);
        $this->get(route('checkout'))->assertOk();
        $this->post(route('checkout.store'), $this->orderFields())->assertRedirect();

        $order = Order::query()->first();
        $this->get(route('checkout.confirmation', $order))->assertOk();

        $this->flushSession();
        $this->get(route('checkout.confirmation', $order))->assertForbidden();
    }

    public function test_authenticated_confirmation_is_limited_to_the_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $variant = $this->makeVariant();

        $this->actingAs($owner)->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $this->actingAs($owner)->get(route('checkout'))->assertOk();
        $this->actingAs($owner)->post(route('checkout.store'), $this->orderFields())->assertRedirect();

        $order = Order::query()->first();

        $this->actingAs($owner)->get(route('checkout.confirmation', $order))->assertOk();
        $this->actingAs($other)->get(route('checkout.confirmation', $order))->assertForbidden();
    }

    public function test_confirmation_cannot_be_opened_by_reference_alone(): void
    {
        $order = Order::factory()->guest()->create();

        $this->get(route('checkout.confirmation', $order))->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function orderFields(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Ada Shopper',
            'customer_email' => 'ada@example.com',
            'shipping_name' => 'Ada Shopper',
            'shipping_phone' => '+15555550100',
            'shipping_address_line' => '10 Demo Street',
            'shipping_city' => 'Boston',
            'shipping_postal_code' => '02108',
            'shipping_country' => 'United States',
            'payment_method' => 'demo_success',
            'placement_key' => session(CheckoutSession::PLACEMENT_KEY),
        ], $overrides);
    }

    private function makeVariant(
        int $stock = 5,
        string $sku = 'VEL-TEE-BLK-M',
        string $name = 'Classic Cotton Tee',
        float $price = 40.00,
        string $size = 'M',
        string $color = 'Black',
    ): ProductVariant {
        $product = Product::factory()->create([
            'name' => $name,
            'base_price' => $price,
        ]);

        ProductImage::factory()->create([
            'product_id' => $product->id,
            'is_primary' => true,
        ]);

        return ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory()->create(['name' => $size])->id,
            'color_id' => Color::factory()->create(['name' => $color])->id,
            'sku' => $sku,
            'stock_quantity' => $stock,
            'is_active' => true,
        ]);
    }
}
