<?php

namespace Tests\Feature\Storefront;

use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Services\Cart\SessionCart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_cart_page_renders(): void
    {
        $this->get('/cart')
            ->assertOk()
            ->assertSee('Your cart is empty')
            ->assertSee('data-cart-count="0"', false);
    }

    public function test_guest_can_add_an_active_variant_to_the_cart(): void
    {
        $variant = $this->makeVariant();

        $this->from(route('products.show', $variant->product->slug))
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 2,
            ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Added to cart.');

        $this->get(route('cart'))
            ->assertOk()
            ->assertSee('Classic Cotton Tee')
            ->assertSee('Black')
            ->assertSee('M')
            ->assertSee('VEL-TEE-BLK-M')
            ->assertSee('$40.00')
            ->assertSee('$80.00')
            ->assertSee('data-cart-count="2"', false);
    }

    public function test_adding_the_same_variant_increments_quantity(): void
    {
        $variant = $this->makeVariant(stock: 5);

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertSessionHas('status');

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertSessionHas('status');

        $this->get(route('cart'))
            ->assertOk()
            ->assertSee('value="3"', false)
            ->assertSee('$120.00')
            ->assertSee('data-cart-count="3"', false);
    }

    public function test_add_is_blocked_when_quantity_exceeds_stock(): void
    {
        $variant = $this->makeVariant(stock: 2);

        $this->from(route('products.show', $variant->product->slug))
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 3,
            ])
            ->assertRedirect()
            ->assertSessionHas('error')
            ->assertSessionMissing(SessionCart::SESSION_KEY);

        $this->get(route('cart'))
            ->assertSee('Your cart is empty')
            ->assertDontSee('Classic Cotton Tee');
    }

    public function test_add_is_blocked_when_cart_plus_quantity_exceeds_stock(): void
    {
        $variant = $this->makeVariant(stock: 3);

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertSessionHas('status');

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertSessionHas('error');

        $this->get(route('cart'))
            ->assertSee('value="2"', false)
            ->assertSee('data-cart-count="2"', false);
    }

    public function test_inactive_variant_cannot_be_added(): void
    {
        $variant = $this->makeVariant(stock: 5, active: false);

        $this->from(route('products.show', $variant->product->slug))
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ])
            ->assertSessionHasErrors('product_variant_id');

        $this->get(route('cart'))->assertSee('Your cart is empty');
    }

    public function test_cart_uses_price_override_when_present(): void
    {
        $variant = $this->makeVariant(stock: 5, priceOverride: 32.50);

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->get(route('cart'))
            ->assertSee('$32.50')
            ->assertSee('$65.00')
            ->assertDontSee('$80.00');
    }

    public function test_cart_quantity_can_be_updated_within_stock(): void
    {
        $variant = $this->makeVariant(stock: 6);

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->patch(route('cart.items.update', $variant), [
            'quantity' => 5,
        ])
            ->assertRedirect(route('cart'))
            ->assertSessionHas('status', 'Cart updated.');

        $this->get(route('cart'))
            ->assertSee('value="5"', false)
            ->assertSee('$200.00')
            ->assertSee('data-cart-count="5"', false);
    }

    public function test_cart_quantity_update_is_blocked_when_exceeding_stock(): void
    {
        $variant = $this->makeVariant(stock: 4);

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->from(route('cart'))
            ->patch(route('cart.items.update', $variant), [
                'quantity' => 9,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->get(route('cart'))
            ->assertSee('value="2"', false)
            ->assertSee('data-cart-count="2"', false);
    }

    public function test_cart_item_can_be_removed(): void
    {
        $variant = $this->makeVariant();

        $this->post(route('cart.items.store'), [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->delete(route('cart.items.destroy', $variant))
            ->assertRedirect(route('cart'))
            ->assertSessionHas('status', 'Item removed.');

        $this->get(route('cart'))
            ->assertSee('Your cart is empty')
            ->assertDontSee('Classic Cotton Tee')
            ->assertSee('data-cart-count="0"', false);
    }

    public function test_product_page_add_to_cart_uses_selected_variant(): void
    {
        $variant = $this->makeVariant();

        $this->get(route('products.show', [
            'slug' => $variant->product->slug,
            'color' => 'Black',
            'size' => 'M',
        ]))
            ->assertOk()
            ->assertSee('Add to cart')
            ->assertSee('Buy now')
            ->assertDontSee('Add to cart — Coming Soon')
            ->assertDontSee('Save to wishlist</span>', false)
            ->assertDontSee('Quantity')
            ->assertDontSee('VEL-TEE-BLK-M')
            ->assertSee('name="product_variant_id"', false)
            ->assertSee('value="'.$variant->id.'"', false);
    }

    public function test_buy_now_opens_checkout_with_only_that_variant(): void
    {
        $other = $this->makeVariant();
        $this->post(route('cart.items.store'), [
            'product_variant_id' => $other->id,
            'quantity' => 1,
        ]);

        $product = Product::factory()->create(['name' => 'Buy Now Coat']);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory()->create(['name' => 'S'])->id,
            'color_id' => Color::factory()->create(['name' => 'Camel'])->id,
            'sku' => 'VEL-BUY-CAM-S',
            'stock_quantity' => 3,
            'is_active' => true,
        ]);

        $this->from(route('products.show', $product->slug))
            ->post(route('cart.items.buy'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ])
            ->assertRedirect(route('checkout'));

        $this->assertSame([$variant->id => 1], session(SessionCart::SESSION_KEY));

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee('Buy Now Coat')
            ->assertDontSee('Classic Cotton Tee');
    }

    private function makeVariant(int $stock = 5, bool $active = true, ?float $priceOverride = null): ProductVariant
    {
        $product = Product::factory()->create([
            'name' => 'Classic Cotton Tee',
            'base_price' => 40.00,
        ]);

        return ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory()->create(['name' => 'M'])->id,
            'color_id' => Color::factory()->create(['name' => 'Black'])->id,
            'sku' => 'VEL-TEE-BLK-M',
            'stock_quantity' => $stock,
            'price_override' => $priceOverride,
            'is_active' => $active,
        ]);
    }
}
