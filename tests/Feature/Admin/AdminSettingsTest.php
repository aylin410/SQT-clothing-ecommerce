<?php

namespace Tests\Feature\Admin;

use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\StoreSetting;
use App\Models\User;
use App\Services\Cart\SessionCart;
use App\Services\Checkout\ShippingCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_settings_that_affect_contact_and_future_shipping(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'admin')
            ->put(route('admin.settings.update'), [
                'store_name' => 'VELORA Studio',
                'contact_email' => 'studio@velora.local',
                'contact_phone' => '+15555550111',
                'store_address' => '1 Atelier Way',
                'shipping_flat_fee' => 12.50,
                'free_shipping_threshold' => 100,
            ])
            ->assertRedirect(route('admin.settings'));

        $this->assertDatabaseHas('store_settings', [
            'store_name' => 'VELORA Studio',
            'contact_email' => 'studio@velora.local',
            'shipping_flat_fee' => 12.50,
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('VELORA Studio')
            ->assertSee('studio@velora.local')
            ->assertSee('1 Atelier Way');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('VELORA Studio');

        $shopper = User::factory()->create();
        $variant = $this->makeVariant(40.00);
        $this->actingAs($shopper)
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ]);
        $this->actingAs($shopper)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('$12.50');

        $this->assertSame(1, session(SessionCart::SESSION_KEY)[$variant->id]);
    }

    public function test_free_shipping_threshold_applies_to_new_quotes_only(): void
    {
        StoreSetting::query()->create([
            'store_name' => 'VELORA',
            'contact_email' => 'hello@velora.local',
            'shipping_flat_fee' => 8.00,
            'free_shipping_threshold' => 50,
        ]);

        $calculator = new ShippingCalculator;
        $this->assertSame(8.00, $calculator->forSubtotal(40.00));
        $this->assertSame(0.0, $calculator->forSubtotal(50.00));
    }

    public function test_default_shipping_fee_is_used_when_settings_are_missing(): void
    {
        $this->assertSame(ShippingCalculator::FLAT_RATE, (new ShippingCalculator)->forSubtotal(20.00));
    }

    private function makeVariant(float $price): ProductVariant
    {
        $product = Product::factory()->create(['base_price' => $price, 'is_active' => true]);
        ProductImage::factory()->create(['product_id' => $product->id, 'is_primary' => true]);

        return ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory()->create()->id,
            'color_id' => Color::factory()->create()->id,
            'stock_quantity' => 5,
            'is_active' => true,
        ]);
    }
}
