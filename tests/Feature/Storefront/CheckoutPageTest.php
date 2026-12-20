<?php

namespace Tests\Feature\Storefront;

use App\Models\Color;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use App\Services\Cart\SessionCart;
use App\Services\Checkout\CheckoutService;
use App\Services\Checkout\ShippingCalculator;
use App\Services\Checkout\TaxCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_with_a_valid_cart_can_open_checkout(): void
    {
        $variant = $this->makeVariant();

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Checkout')
            ->assertSee('Classic Cotton Tee')
            ->assertSee('continue as a guest', false)
            ->assertSee('Sign in')
            ->assertSee('Full name')
            ->assertSee('Email')
            ->assertSee('Phone')
            ->assertSee('Address')
            ->assertSee('City')
            ->assertSee('Postal code')
            ->assertSee('Country')
            ->assertSee('href="'.route('login').'"', false);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_guest_with_empty_cart_is_redirected_to_cart(): void
    {
        $this->get(route('checkout'))
            ->assertRedirect(route('cart'))
            ->assertSessionHas('error');
    }

    public function test_guest_is_returned_to_checkout_after_login_and_keeps_the_cart(): void
    {
        $user = User::factory()->create([
            'email' => 'shopper@example.com',
            'password' => 'secret-pass',
        ]);
        $variant = $this->makeVariant();

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->get(route('checkout'))->assertOk();

        $this->post(route('login.store'), [
            'email' => 'shopper@example.com',
            'password' => 'secret-pass',
        ])->assertRedirect(route('checkout'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_authenticated_customer_can_open_checkout_with_a_valid_cart(): void
    {
        $user = User::factory()->create(['name' => 'Ada Shopper']);
        $variant = $this->makeVariant();

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 2,
            ]);

        $this->actingAs($user)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Checkout')
            ->assertSee('Ada Shopper')
            ->assertSee($user->email)
            ->assertSee('Classic Cotton Tee')
            ->assertSee('Black')
            ->assertSee('M')
            ->assertSee('VEL-TEE-BLK-M')
            ->assertSee('$80.00')
            ->assertSee('$'.number_format(ShippingCalculator::FLAT_RATE, 2))
            ->assertSee('$'.number_format($this->checkoutTotal(80), 2))
            ->assertSee('Tax')
            ->assertDontSee('Payment outcome')
            ->assertDontSee('Demo decline')
            ->assertSee('Place order')
            ->assertDontSee('continue as a guest', false)
            ->assertDontSee('coming in Task 04');
    }

    public function test_checkout_prefills_the_customers_default_saved_address(): void
    {
        $user = User::factory()->create(['name' => 'Ada Shopper']);
        CustomerAddress::factory()->create([
            'user_id' => $user->id,
            'recipient_name' => 'Ada Office',
            'address_line' => '1 Market Street',
            'is_default' => false,
        ]);
        CustomerAddress::factory()->default()->create([
            'user_id' => $user->id,
            'recipient_name' => 'Ada Home',
            'address_line' => '10 Demo Street',
            'city' => 'Boston',
        ]);
        $variant = $this->makeVariant();

        $this->actingAs($user)
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ]);

        $this->actingAs($user)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Ada Home')
            ->assertSee('10 Demo Street')
            ->assertSee('Ada Office')
            ->assertSee('Enter a new address')
            ->assertSee('data-new-address-fields', false)
            ->assertSee('data-manual', false);
    }

    public function test_admin_opens_storefront_checkout_as_guest(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'VELORA Administrator',
            'email' => 'admin@velora.local',
        ]);
        $variant = $this->makeVariant();

        $this->actingAs($admin, 'admin')
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ]);

        $this->actingAs($admin, 'admin')
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('continue as a guest')
            ->assertDontSee('Customer access required')
            ->assertDontSee('VELORA Administrator')
            ->assertDontSee('admin@velora.local')
            ->assertDontSee('Use a saved address');
    }

    public function test_admin_web_session_does_not_prefill_checkout(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'VELORA Administrator',
            'email' => 'admin@velora.local',
        ]);
        $variant = $this->makeVariant();

        $this->actingAs($admin, 'web')
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ]);

        $this->actingAs($admin, 'web')
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('continue as a guest')
            ->assertDontSee('VELORA Administrator')
            ->assertDontSee('admin@velora.local');
    }

    public function test_empty_cart_redirects_authenticated_customer_from_checkout_to_cart(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('checkout'))
            ->assertRedirect(route('cart'))
            ->assertSessionHas('error');
    }

    public function test_guest_checkout_totals_are_calculated_on_the_server(): void
    {
        $variant = $this->makeVariant(priceOverride: 32.50);

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('$32.50')
            ->assertSee('$65.00')
            ->assertSee('$'.number_format($this->checkoutTotal(65), 2))
            ->assertDontSee('$80.00');
    }

    public function test_inactive_variant_in_the_cart_blocks_guest_checkout(): void
    {
        $variant = $this->makeVariant();

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $variant->update(['is_active' => false]);

        $this->get(route('checkout'))
            ->assertRedirect(route('cart'))
            ->assertSessionHas('error');

        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_insufficient_stock_blocks_guest_checkout_and_keeps_the_cart(): void
    {
        $variant = $this->makeVariant(stock: 3);

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $variant->update(['stock_quantity' => 1]);

        $this->get(route('checkout'))
            ->assertRedirect(route('cart'))
            ->assertSessionHas('error');

        $this->assertSame(2, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_cart_page_links_to_checkout_when_it_has_items(): void
    {
        $variant = $this->makeVariant();

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->get(route('cart'))
            ->assertOk()
            ->assertSee('Continue to checkout')
            ->assertSee('href="'.route('checkout').'"', false)
            ->assertDontSee('Checkout — Coming Soon');
    }

    public function test_get_checkout_cannot_create_an_order_for_a_guest(): void
    {
        $variant = $this->makeVariant();

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->get(route('checkout'))->assertOk();
        $this->from(route('checkout'))->post(route('checkout.store'), [])
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors(['customer_name', 'customer_email']);

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
        $this->assertDatabaseCount('users', 0);
        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_checkout_owner_id_uses_the_authenticated_customer_not_an_email_match(): void
    {
        $existing = User::factory()->create(['email' => 'same@example.com']);
        $guestEmailOwner = $this->app->make(CheckoutService::class)->ownerUserId(null);
        $customerOwner = $this->app->make(CheckoutService::class)->ownerUserId($existing);
        $adminOwner = $this->app->make(CheckoutService::class)->ownerUserId(
            User::factory()->admin()->create(['email' => 'admin-same@example.com']),
        );

        $this->assertNull($guestEmailOwner);
        $this->assertSame($existing->id, $customerOwner);
        $this->assertNull($adminOwner);
    }

    private function checkoutTotal(float $subtotal): float
    {
        return $subtotal
            + ShippingCalculator::FLAT_RATE
            + app(TaxCalculator::class)->forSubtotal($subtotal);
    }

    private function makeVariant(int $stock = 5, ?float $priceOverride = null): ProductVariant
    {
        $product = Product::factory()->create([
            'name' => 'Classic Cotton Tee',
            'base_price' => 40.00,
        ]);

        ProductImage::factory()->create([
            'product_id' => $product->id,
            'is_primary' => true,
        ]);

        return ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory()->create(['name' => 'M'])->id,
            'color_id' => Color::factory()->create(['name' => 'Black'])->id,
            'sku' => 'VEL-TEE-BLK-M',
            'stock_quantity' => $stock,
            'price_override' => $priceOverride,
            'is_active' => true,
        ]);
    }
}
