<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoProductSeeder;
use Database\Seeders\HomepageSectionSeeder;
use Database\Seeders\SizeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeededCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_shared_catalog_with_variants(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(6, Size::query()->count());
        $this->assertSame(8, Color::query()->count());
        $this->assertGreaterThanOrEqual(45, Category::query()->count());
        $this->assertSame(5, Product::query()->count());
        $this->assertSame(42, ProductVariant::query()->count());

        $tee = Product::query()->where('slug', 'classic-cotton-tee')->with('variants')->first();
        $this->assertNotNull($tee);
        $this->assertSame(10, $tee->variants->count());
        $this->assertTrue($tee->variants->contains('sku', 'VEL-TS-BLA-M'));
        $this->assertSame(20, (int) $tee->variants->firstWhere('sku', 'VEL-TS-BLA-M')->stock_quantity);

        $this->assertTrue(Product::query()->where('slug', 'wool-blend-overcoat')->exists());
        $this->assertTrue(
            ProductVariant::query()->where('sku', 'VEL-SW-CAM-XL')->where('stock_quantity', 0)->exists()
        );
    }

    public function test_seeded_products_are_visible_on_the_storefront(): void
    {
        $this->seed([
            SizeSeeder::class,
            ColorSeeder::class,
            CategorySeeder::class,
            HomepageSectionSeeder::class,
            DemoProductSeeder::class,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Relaxed Oxford Shirt')
            ->assertSee('images/homepage/hero-desktop.png', false)
            ->assertSee('images/products/relaxed-oxford-shirt.png', false);

        $this->get('/shop')
            ->assertOk()
            ->assertSee('Relaxed Oxford Shirt')
            ->assertSee('Wide-Leg Trouser')
            ->assertSee('Wool-Blend Overcoat')
            ->assertSee('images/products/wool-blend-overcoat.png', false);

        $this->get('/products/classic-cotton-tee')
            ->assertOk()
            ->assertSee('Classic Cotton T-Shirt')
            ->assertSee('images/products/classic-cotton-tee.png', false)
            ->assertSee('Black')
            ->assertSee('White')
            ->assertSee('M');
    }

    public function test_demo_product_seeder_does_not_overwrite_manual_stock_edits(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class, DemoProductSeeder::class]);

        $variant = ProductVariant::query()->where('sku', 'VEL-TS-BLA-S')->firstOrFail();
        $variant->update(['stock_quantity' => 77]);
        Product::query()->where('slug', 'classic-cotton-tee')->update(['name' => 'Edited Tee']);

        $this->seed(DemoProductSeeder::class);

        $this->assertSame(1, Product::query()->where('slug', 'classic-cotton-tee')->count());
        $this->assertSame('Edited Tee', Product::query()->where('slug', 'classic-cotton-tee')->value('name'));
        $this->assertSame(77, (int) $variant->fresh()->stock_quantity);
        $this->assertSame(5, Product::query()->count());
    }
}
