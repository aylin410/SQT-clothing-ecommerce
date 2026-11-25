<?php

namespace Tests\Feature\Catalog;

use App\Models\Category;
use App\Models\Color;
use App\Models\HomepageSection;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Size;
use App\Models\User;
use App\Services\Catalog\ProductCatalogWriter;
use App\Support\Media\DemoAssetMap;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ColorSeeder;
use Database\Seeders\DemoProductSeeder;
use Database\Seeders\HomepageSectionSeeder;
use Database\Seeders\SizeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SharedDemoImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_homepage_and_products_use_git_tracked_images(): void
    {
        $this->seed([
            SizeSeeder::class,
            ColorSeeder::class,
            CategorySeeder::class,
            HomepageSectionSeeder::class,
            DemoProductSeeder::class,
        ]);

        $hero = HomepageSection::query()->where('key', 'hero')->firstOrFail();
        $this->assertSame('images/homepage/hero-desktop.png', $hero->image_path);
        $this->assertStringContainsString('/images/homepage/hero-desktop.png', $hero->imageUrl('desktop'));

        $tee = Product::query()->where('slug', 'classic-cotton-tee')->with('images')->firstOrFail();
        $this->assertSame('images/products/classic-cotton-tee.png', $tee->images->first()->image_path);

        $this->get('/')
            ->assertOk()
            ->assertSee('/images/homepage/hero-desktop.png', false)
            ->assertSee('/images/products/wool-blend-overcoat.png', false);
    }

    public function test_homepage_seeder_does_not_overwrite_admin_copy_or_custom_uploads(): void
    {
        $this->seed(HomepageSectionSeeder::class);

        $hero = HomepageSection::query()->where('key', 'hero')->firstOrFail();
        $hero->update([
            'title' => 'Edited Hero',
            'image_path' => 'homepage/custom-upload.png',
        ]);

        $this->seed(HomepageSectionSeeder::class);

        $hero->refresh();
        $this->assertSame('Edited Hero', $hero->title);
        $this->assertSame('homepage/custom-upload.png', $hero->image_path);
        $this->assertSame(1, HomepageSection::query()->where('key', 'hero')->count());
    }

    public function test_demo_product_seeder_does_not_replace_custom_product_photos(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class, DemoProductSeeder::class]);

        $product = Product::query()->where('slug', 'classic-cotton-tee')->firstOrFail();
        $product->images()->first()->update(['image_path' => 'products/1/custom.png']);

        $this->seed(DemoProductSeeder::class);

        $this->assertSame('products/1/custom.png', $product->images()->first()->image_path);
        $this->assertSame(1, $product->images()->count());
    }

    public function test_admin_upload_still_uses_storage_and_does_not_delete_shared_files(): void
    {
        Storage::fake('public');
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class]);

        $category = Category::query()->where('slug', 't-shirts')->firstOrFail();
        $size = Size::query()->where('name', 'M')->firstOrFail();
        $color = Color::query()->where('name', 'Black')->firstOrFail();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/products', [
                'name' => 'Storage Tee',
                'description' => 'Uploaded in admin.',
                'category_id' => $category->id,
                'base_price' => 20,
                'gender' => 'unisex',
                'is_active' => '1',
                'images' => [UploadedFile::fake()->image('front.jpg', 200, 200)],
                'variants' => [[
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'sku' => 'STOR-TEE-M',
                    'stock_quantity' => 2,
                ]],
            ])
            ->assertRedirect();

        $product = Product::query()->where('slug', 'storage-tee')->firstOrFail();
        $this->assertTrue(str_starts_with($product->images()->first()->image_path, 'products/'));
        Storage::disk('public')->assertExists($product->images()->first()->image_path);

        $sharedPath = DemoAssetMap::products()['classic-cotton-tee'];
        $product->images()->create([
            'image_path' => $sharedPath,
            'alt_text' => 'Shared',
            'sort_order' => 2,
            'is_primary' => false,
        ]);
        $sharedImage = $product->images()->where('image_path', $sharedPath)->firstOrFail();

        app(ProductCatalogWriter::class)->save(
            $product,
            $product->only(['name', 'slug', 'description', 'category_id', 'base_price', 'gender', 'season', 'is_active']),
            [],
            [$sharedImage->id],
            [[
                'id' => $product->variants()->first()->id,
                'size_id' => $size->id,
                'color_id' => $color->id,
                'sku' => 'STOR-TEE-M',
                'stock_quantity' => 2,
                'is_active' => true,
            ]],
            null,
        );

        $this->assertDatabaseMissing('product_images', ['id' => $sharedImage->id]);
        $this->assertFileExists(public_path($sharedPath));
    }

    public function test_legacy_storage_hashes_are_rewritten_to_shared_paths(): void
    {
        $this->seed([SizeSeeder::class, ColorSeeder::class, CategorySeeder::class]);

        $hero = HomepageSection::query()->create([
            'key' => 'hero',
            'placement' => 'hero',
            'title' => 'Everyday Style, Effortlessly.',
            'image_path' => 'homepage/MPm2SgcIZXLF5puErIOhBgU5YlGTDXAjIk6aAD26.png',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $category = Category::query()->where('slug', 't-shirts')->firstOrFail();
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Classic Cotton T-Shirt',
            'slug' => 'classic-cotton-tee',
            'description' => 'A washed cotton crewneck with a relaxed shoulder.',
            'base_price' => 28,
            'gender' => 'unisex',
            'is_active' => true,
        ]);
        ProductImage::query()->create([
            'product_id' => $product->id,
            'image_path' => 'products/1/crtz7yyijjdIEndshtYNvNjTvVGJhJ60nu8ju3zX.png',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $this->seed([HomepageSectionSeeder::class, DemoProductSeeder::class]);

        $this->assertSame('images/homepage/hero-desktop.png', $hero->fresh()->image_path);
        $this->assertSame('images/products/classic-cotton-tee.png', $product->images()->first()->image_path);
    }
}
