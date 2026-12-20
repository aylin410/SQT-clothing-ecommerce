<?php

namespace Tests\Feature\Catalog;

use App\Enums\ProductSeason;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use Database\Seeders\CatalogExpansionSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DemoProductSeeder;
use Database\Seeders\SizeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogExpansionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_expansion_seeder_adds_ten_products_with_shared_images(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class, DemoProductSeeder::class]);
        $this->assertSame(5, Product::query()->count());

        $this->seed(CatalogExpansionSeeder::class);

        $this->assertSame(15, Product::query()->count());
        $this->assertSame(10, Product::query()->whereIn('slug', CatalogExpansionSeeder::EXPANSION_SLUGS)->count());
        $this->assertSame(10, ProductImage::query()->whereIn('product_id', Product::query()->whereIn('slug', CatalogExpansionSeeder::EXPANSION_SLUGS)->pluck('id'))->count());
        $this->assertSame(
            'images/products/high-rise-straight-jean.png',
            Product::query()->where('slug', 'high-rise-straight-jean')->first()?->images()->value('image_path'),
        );

        $this->assertTrue(Size::query()->where('name', 'One Size')->exists());
        $this->assertTrue(Size::query()->where('name', '10')->exists());

        $springCount = Product::query()
            ->whereIn('slug', CatalogExpansionSeeder::EXPANSION_SLUGS)
            ->where('season', ProductSeason::SpringSummer)
            ->count();
        $this->assertGreaterThanOrEqual(2, $springCount);
    }

    public function test_expansion_seeder_is_idempotent_and_preserves_stock_edits(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class, DemoProductSeeder::class, CatalogExpansionSeeder::class]);

        $variant = ProductVariant::query()->where('sku', 'VEL-JN-HR-BLA-S')->firstOrFail();
        $variant->update(['stock_quantity' => 55]);
        Product::query()->where('slug', 'high-rise-straight-jean')->update(['name' => 'Edited Jean']);

        $this->seed(CatalogExpansionSeeder::class);

        $this->assertSame(15, Product::query()->count());
        $this->assertSame('Edited Jean', Product::query()->where('slug', 'high-rise-straight-jean')->value('name'));
        $this->assertSame(55, (int) $variant->fresh()->stock_quantity);
    }
}
