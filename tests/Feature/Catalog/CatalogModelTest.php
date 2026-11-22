<?php

namespace Tests\Feature\Catalog;

use App\Enums\ProductGender;
use App\Enums\ProductSeason;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class CatalogModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_parent_child_relationship(): void
    {
        $parent = Category::factory()->create(['name' => 'Tops']);
        $child = Category::factory()->create(['parent_id' => $parent->id, 'name' => 'T-Shirts']);

        $this->assertTrue($parent->children->contains($child));
        $this->assertTrue($child->parent->is($parent));
    }

    public function test_category_cannot_be_its_own_parent(): void
    {
        $category = Category::factory()->create();

        $this->expectException(InvalidArgumentException::class);

        $category->parent_id = $category->id;
        $category->save();
    }

    public function test_product_relationships(): void
    {
        $product = Product::factory()->create();
        $image = ProductImage::factory()->create(['product_id' => $product->id]);
        $variant = ProductVariant::factory()->create(['product_id' => $product->id]);

        $this->assertTrue($product->category()->exists());
        $this->assertTrue($product->images->contains($image));
        $this->assertTrue($product->variants->contains($variant));
        $this->assertTrue($variant->size()->exists());
        $this->assertTrue($variant->color()->exists());
        $this->assertTrue($variant->product->is($product));
    }

    public function test_product_slugs_are_unique(): void
    {
        Product::factory()->create(['slug' => 'classic-tee']);

        $this->expectException(QueryException::class);

        Product::factory()->create(['slug' => 'classic-tee']);
    }

    public function test_category_slugs_are_unique(): void
    {
        Category::factory()->create(['slug' => 'shirts']);

        $this->expectException(QueryException::class);

        Category::factory()->create(['slug' => 'shirts']);
    }

    public function test_variant_sku_is_unique(): void
    {
        ProductVariant::factory()->create(['sku' => 'VEL-001']);

        $this->expectException(QueryException::class);

        ProductVariant::factory()->create(['sku' => 'VEL-001']);
    }

    public function test_variant_product_size_color_combination_is_unique(): void
    {
        $product = Product::factory()->create();
        $size = Size::factory()->create();
        $color = Color::factory()->create();

        ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => $size->id,
            'color_id' => $color->id,
        ]);

        $this->expectException(QueryException::class);

        ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => $size->id,
            'color_id' => $color->id,
        ]);
    }

    public function test_stock_cannot_be_negative(): void
    {
        $this->expectException(QueryException::class);

        ProductVariant::factory()->create(['stock_quantity' => -1]);
    }

    public function test_prices_are_stored_as_decimals(): void
    {
        $product = Product::factory()->create(['base_price' => '49.90']);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'price_override' => '55.50',
        ]);

        $product->refresh();
        $variant->refresh();

        $this->assertSame('49.90', $product->base_price);
        $this->assertSame('55.50', $variant->price_override);
        $this->assertSame(ProductGender::class, $product->gender::class);
    }

    public function test_product_requires_a_valid_category(): void
    {
        $this->expectException(QueryException::class);

        Product::factory()->create(['category_id' => 999_999]);
    }

    public function test_product_name_is_required(): void
    {
        $this->expectException(QueryException::class);

        Product::query()->create([
            'category_id' => Category::factory()->create()->id,
            'name' => null,
            'slug' => 'missing-name',
            'description' => 'Test',
            'base_price' => 10,
            'gender' => ProductGender::Unisex,
            'is_active' => true,
        ]);
    }

    public function test_collection_scopes_use_gender_season_and_created_at(): void
    {
        $women = Product::factory()->create(['gender' => ProductGender::Women, 'season' => null]);
        $men = Product::factory()->create(['gender' => ProductGender::Men, 'season' => ProductSeason::FallWinter]);
        $unisex = Product::factory()->create(['gender' => ProductGender::Unisex, 'season' => ProductSeason::FallWinter]);

        $this->assertTrue(Product::query()->forWomen()->get()->contains($women));
        $this->assertTrue(Product::query()->forWomen()->get()->contains($unisex));
        $this->assertFalse(Product::query()->forWomen()->get()->contains($men));

        $this->assertTrue(Product::query()->forMen()->get()->contains($men));
        $this->assertTrue(Product::query()->forSeason(ProductSeason::FallWinter)->get()->contains($unisex));

        $latest = Product::query()->newArrivals()->first();
        $this->assertNotNull($latest);
        $this->assertTrue($latest->created_at->greaterThanOrEqualTo($women->created_at));
    }

    public function test_deleting_a_product_cascades_images_and_variants(): void
    {
        $product = Product::factory()->create();
        $image = ProductImage::factory()->create(['product_id' => $product->id]);
        $variant = ProductVariant::factory()->create(['product_id' => $product->id]);

        $product->delete();

        $this->assertDatabaseMissing('product_images', ['id' => $image->id]);
        $this->assertDatabaseMissing('product_variants', ['id' => $variant->id]);
    }
}
