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
            'product' => ['/products/classic-cotton-tee'],
            'category' => ['/categories/t-shirts'],
            'cart' => ['/cart'],
            'wishlist' => ['/wishlist'],
            'checkout' => ['/checkout'],
            'login' => ['/login'],
            'register' => ['/register'],
            'profile' => ['/account'],
            'about' => ['/about'],
            'contact' => ['/contact'],
            'faq' => ['/faq'],
            'shipping' => ['/shipping-returns'],
            'women' => ['/collections/women'],
            'men' => ['/collections/men'],
            'fall-winter' => ['/collections/fall-winter'],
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
            'edit' => ['/admin/products/classic-cotton-tee/edit'],
            'categories' => ['/admin/categories'],
            'inventory' => ['/admin/inventory'],
            'orders' => ['/admin/orders'],
            'customers' => ['/admin/customers'],
            'reports' => ['/admin/reports'],
            'settings' => ['/admin/settings'],
            'homepage' => ['/admin/homepage'],
        ];
    }

    #[DataProvider('storefrontPages')]
    public function test_storefront_preview_pages_render(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    #[DataProvider('adminPages')]
    public function test_admin_preview_pages_render_with_unsecured_notice(string $uri): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee('Admin UI preview — not secured', false);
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

    public function test_products_dropdown_uses_active_preview_categories_only(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="products-menu"', false)
            ->assertSee('>Shirts</a>', false)
            ->assertDontSee('Archive', false);
    }

    public function test_inactive_preview_category_is_not_found(): void
    {
        $this->get('/categories/archive')->assertNotFound();
    }
}
