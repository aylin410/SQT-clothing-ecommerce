<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UiPreviewRoutesTest extends TestCase
{
    /**
     * @return array<string, array{0: string}>
     */
    public static function storefrontPages(): array
    {
        return [
            'home' => ['/'],
            'shop' => ['/shop'],
            'cart' => ['/cart'],
            'wishlist' => ['/wishlist'],
            'login' => ['/login'],
            'register' => ['/register'],
            'about' => ['/about'],
            'privacy' => ['/privacy'],
            'contact' => ['/contact'],
            'faq' => ['/faq'],
            'shipping' => ['/shipping-returns'],
            'women' => ['/collections/women'],
            'men' => ['/collections/men'],
            'fall-winter' => ['/collections/fall-winter'],
            'spring-summer' => ['/collections/spring-summer'],
            'new-arrivals' => ['/collections/new-arrivals'],
        ];
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['/admin'],
            'products' => ['/admin/products'],
            'create' => ['/admin/products/create'],
            'categories' => ['/admin/categories'],
            'inventory' => ['/admin/inventory'],
            'orders' => ['/admin/orders'],
            'customers' => ['/admin/customers'],
            'messages' => ['/admin/messages'],
            'reports' => ['/admin/reports'],
            'settings' => ['/admin/settings'],
            'content' => ['/admin/content'],
            'homepage' => ['/admin/homepage'],
        ];
    }

    #[DataProvider('storefrontPages')]
    public function test_storefront_preview_pages_render(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    #[DataProvider('adminPages')]
    public function test_guest_cannot_open_admin_pages(string $uri): void
    {
        $this->get($uri)->assertRedirect(route('admin.login'));
    }

    public function test_guest_is_redirected_from_account_profile_to_login(): void
    {
        $this->get('/account')->assertRedirect(route('login'));
        $this->get('/account/profile')->assertRedirect(route('login'));
        $this->get('/account/orders')->assertRedirect(route('login'));
        $this->get('/account/addresses')->assertRedirect(route('login'));
    }

    public function test_guest_with_empty_cart_is_redirected_from_checkout_to_cart(): void
    {
        $this->get('/checkout')->assertRedirect(route('cart'));
    }

    public function test_unknown_preview_product_is_not_found(): void
    {
        $this->get('/products/does-not-exist')->assertNotFound();
    }

    public function test_home_does_not_claim_database_products(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('VELORA | Modern Clothing')
            ->assertSee('Everyday Style, Effortlessly.', false)
            ->assertSee('Women', false)
            ->assertSee('New Arrivals', false);
    }

    public function test_season_links_are_present(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Fall / Winter', false)
            ->assertSee('Spring / Summer', false)
            ->assertDontSee('id="products-menu"', false);
    }

    public function test_inactive_preview_category_is_not_found(): void
    {
        $this->get('/categories/archive')->assertNotFound();
    }
}
