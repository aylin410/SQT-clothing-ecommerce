<?php

namespace Tests\Feature\Storefront;

use App\Enums\ProductGender;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use Database\Seeders\CatalogExpansionSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DemoProductSeeder;
use Database\Seeders\SizeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_hierarchy_appears_in_women_and_products_menus(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="women-menu"', false)
            ->assertSee('id="men-menu"', false)
            ->assertSee('Spring / Summer', false)
            ->assertDontSee('id="products-menu"', false)
            ->assertDontSee('href="'.route('categories.show', 'clothing').'"', false)
            ->assertSee('categories/clothing?gender=women', false)
            ->assertSee('>T-Shirts</a>', false)
            ->assertSee('Sneakers')
            ->assertDontSee('Archive', false);
    }

    public function test_parent_category_page_includes_descendant_products(): void
    {
        $clothing = Category::factory()->create(['slug' => 'clothing-live', 'name' => 'Clothing Live']);
        $tops = Category::factory()->create(['slug' => 'tops-live', 'parent_id' => $clothing->id]);
        $tees = Category::factory()->create(['slug' => 'tees-live', 'parent_id' => $tops->id]);
        Product::factory()->create(['category_id' => $tees->id, 'name' => 'Nested Tee', 'is_active' => true]);

        $this->get('/categories/clothing-live')
            ->assertOk()
            ->assertSee('Nested Tee');
    }

    public function test_shop_category_filter_omits_the_top_level_clothing_entry(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class]);

        $this->get(route('shop'))
            ->assertOk()
            ->assertSee('— T-Shirts', false)
            ->assertDontSee('<option value="clothing">Clothing</option>', false);
    }

    public function test_inactive_category_is_hidden_from_menu_and_pages(): void
    {
        Category::factory()->create(['name' => 'Shown', 'slug' => 'shown-cat', 'is_active' => true]);
        Category::factory()->inactive()->create(['name' => 'Hidden Archive', 'slug' => 'hidden-archive']);

        $this->get('/')->assertDontSee('Hidden Archive');
        $this->get('/categories/hidden-archive')->assertNotFound();
    }

    public function test_product_detail_uses_mysql_variants_and_hides_out_of_stock_size(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class, DemoProductSeeder::class]);

        $this->get('/products/classic-cotton-tee')
            ->assertOk()
            ->assertSee('Classic Cotton T-Shirt')
            ->assertDontSee('VEL-TS-BLA-XS', false)
            ->assertDontSee('Quantity')
            ->assertSee('Add to cart')
            ->assertSee('Buy now')
            ->assertDontSee('Add to cart — Coming Soon');

        $this->get('/products/merino-crew-sweater?color=Camel&size=XL')
            ->assertOk()
            ->assertSee('Out of Stock');
    }

    public function test_women_collection_excludes_men_only_products(): void
    {
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Women Trouser',
            'gender' => ProductGender::Women,
        ]);
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Men Only Coat',
            'gender' => ProductGender::Men,
        ]);

        $this->get('/collections/women')
            ->assertOk()
            ->assertSee('Women Trouser')
            ->assertDontSee('Men Only Coat');
    }

    public function test_demo_product_seeder_is_idempotent_and_preserves_edits(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class, DemoProductSeeder::class]);
        $product = Product::query()->where('slug', 'classic-cotton-tee')->firstOrFail();
        $variant = $product->variants()->firstOrFail();
        $variant->update(['stock_quantity' => 99]);

        $this->seed([DemoProductSeeder::class]);

        $this->assertSame(1, Product::query()->where('slug', 'classic-cotton-tee')->count());
        $this->assertSame(99, $variant->fresh()->stock_quantity);
    }

    public function test_product_detail_shows_related_products_from_same_category(): void
    {
        $this->seed([
            SizeSeeder::class,
            ColorSeeder::class,
            CategorySeeder::class,
            DemoProductSeeder::class,
            CatalogExpansionSeeder::class,
        ]);

        $this->get('/products/high-rise-straight-jean')
            ->assertOk()
            ->assertSee('Related products', false)
            ->assertSee('Slim Tapered Jean', false)
            ->assertSee(route('products.show', 'slim-tapered-jean'), false);

        $this->get('/products/wool-blend-overcoat')
            ->assertOk()
            ->assertSee('Related products', false)
            ->assertSee('Striped Jersey Tee', false);
    }

    public function test_expansion_product_without_images_adds_to_cart(): void
    {
        $this->seed([
            SizeSeeder::class,
            ColorSeeder::class,
            CategorySeeder::class,
            DemoProductSeeder::class,
            CatalogExpansionSeeder::class,
        ]);

        $variant = ProductVariant::query()->where('sku', 'VEL-SN-LP-WHI-10')->firstOrFail();

        $this->from(route('products.show', 'low-profile-canvas-sneaker'))
            ->post(route('cart.items.store'), [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ])
            ->assertRedirect(route('products.show', 'low-profile-canvas-sneaker'))
            ->assertSessionHas('status', 'Added to cart.');
    }

    public function test_admin_inventory_shows_availability(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Stock Tee']);
        ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => Size::factory(),
            'color_id' => Color::factory(),
            'stock_quantity' => 0,
            'sku' => 'VEL-ZERO-1',
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/inventory')
            ->assertOk()
            ->assertSee('Stock Tee')
            ->assertSee('Out of stock')
            ->assertSee('VEL-ZERO-1');
    }
}
