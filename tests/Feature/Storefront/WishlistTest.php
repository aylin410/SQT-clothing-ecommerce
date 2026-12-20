<?php

namespace Tests\Feature\Storefront;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\WishlistItem;
use App\Services\Wishlist\WishlistService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_toggle_a_product_on_the_session_wishlist(): void
    {
        $product = $this->makeProduct();

        $this->from(route('shop'))
            ->post(route('wishlist.toggle', $product))
            ->assertRedirect(route('shop'));

        $this->assertSame([$product->id], session(WishlistService::SESSION_KEY));

        $this->get(route('wishlist'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('View product')
            ->assertDontSee('Coming Soon');

        $this->from(route('shop'))
            ->post(route('wishlist.toggle', $product))
            ->assertRedirect(route('shop'));

        $this->assertSame([], session(WishlistService::SESSION_KEY));
        $this->assertDatabaseCount('wishlist_items', 0);
    }

    public function test_customer_wishlist_is_persisted_and_does_not_duplicate(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();

        $this->actingAs($user)->post(route('wishlist.toggle', $product));
        $this->actingAs($user)->post(route('wishlist.toggle', $product));
        $this->actingAs($user)->post(route('wishlist.toggle', $product));

        $this->assertDatabaseCount('wishlist_items', 1);
        $this->assertDatabaseHas('wishlist_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_guest_wishlist_merges_when_the_customer_signs_in(): void
    {
        $user = User::factory()->create([
            'email' => 'ada@example.com',
            'password' => 'secret-pass',
        ]);
        $product = $this->makeProduct();

        $this->post(route('wishlist.toggle', $product));
        $this->post(route('login.store'), [
            'email' => 'ada@example.com',
            'password' => 'secret-pass',
        ])->assertRedirect(route('account.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertNull(session(WishlistService::SESSION_KEY));
        $this->assertTrue(WishlistItem::query()->where('user_id', $user->id)->where('product_id', $product->id)->exists());

        $this->actingAs($user)
            ->get(route('wishlist'))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_product_cards_show_a_functional_wishlist_control(): void
    {
        $product = $this->makeProduct('Classic Cotton T-Shirt');

        $this->get(route('shop'))
            ->assertOk()
            ->assertSee('Save to wishlist', false)
            ->assertSee('fill-none', false)
            ->assertDontSee('text-red-600', false)
            ->assertDontSee('Save to wishlist — Coming Soon');

        $this->from(route('shop'))->post(route('wishlist.toggle', $product));

        $this->get(route('shop'))
            ->assertOk()
            ->assertSee('Remove from wishlist', false)
            ->assertSee('text-red-600', false);
    }

    public function test_product_page_places_an_icon_only_wishlist_on_the_image(): void
    {
        $product = $this->makeProduct('Classic Cotton T-Shirt');

        $this->get(route('products.show', $product->slug))
            ->assertOk()
            ->assertSee('Save to wishlist', false)
            ->assertDontSee('Save to wishlist</span>', false)
            ->assertSee('Buy now');
    }

    private function makeProduct(string $name = 'Classic Cotton Tee'): Product
    {
        $product = Product::factory()->create([
            'name' => $name,
            'is_active' => true,
        ]);
        ProductImage::factory()->create(['product_id' => $product->id, 'is_primary' => true]);
        ProductVariant::factory()->create([
            'product_id' => $product->id,
            'stock_quantity' => 4,
            'is_active' => true,
        ]);

        return $product;
    }
}
