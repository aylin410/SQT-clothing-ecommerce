<?php

namespace Tests\Feature\Admin;

use App\Enums\ProductGender;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Category, 2: Size, 3: Color}
     */
    private function catalog(): array
    {
        return [
            User::factory()->admin()->create(),
            Category::factory()->create(),
            Size::factory()->create(['name' => 'M']),
            Color::factory()->create(['name' => 'Black']),
        ];
    }

    public function test_admin_can_create_product_with_variant_and_image(): void
    {
        Storage::fake('public');
        [$admin, $category, $size, $color] = $this->catalog();

        $this->actingAs($admin, 'admin')
            ->post('/admin/products', [
                'name' => 'Classic T-Shirt',
                'description' => 'Cotton jersey.',
                'category_id' => $category->id,
                'base_price' => 29.90,
                'gender' => ProductGender::Unisex->value,
                'is_active' => '1',
                'images' => [UploadedFile::fake()->image('front.jpg', 400, 400)],
                'variants' => [
                    [
                        'size_id' => $size->id,
                        'color_id' => $color->id,
                        'sku' => 'TEE-BLK-M',
                        'stock_quantity' => 10,
                    ],
                ],
            ])
            ->assertRedirect();

        $product = Product::query()->where('slug', 'classic-t-shirt')->first();
        $this->assertNotNull($product);
        $this->assertSame(1, $product->variants()->count());
        $this->assertSame(1, $product->images()->count());
        Storage::disk('public')->assertExists($product->images()->first()->image_path);
    }

    public function test_product_validation_requires_name_and_price(): void
    {
        [$admin, $category, $size, $color] = $this->catalog();

        $this->actingAs($admin, 'admin')
            ->post('/admin/products', [
                'description' => 'Missing name',
                'category_id' => $category->id,
                'gender' => ProductGender::Women->value,
                'variants' => [[
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'stock_quantity' => 1,
                ]],
            ])
            ->assertSessionHasErrors(['name', 'base_price']);
    }

    public function test_negative_stock_is_rejected(): void
    {
        [$admin, $category, $size, $color] = $this->catalog();

        $this->actingAs($admin, 'admin')
            ->post('/admin/products', [
                'name' => 'Tee',
                'description' => 'Cotton',
                'category_id' => $category->id,
                'base_price' => 20,
                'gender' => ProductGender::Men->value,
                'variants' => [[
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'stock_quantity' => -1,
                ]],
            ])
            ->assertSessionHasErrors('variants.0.stock_quantity');
    }

    public function test_duplicate_size_color_on_form_is_rejected(): void
    {
        [$admin, $category, $size, $color] = $this->catalog();

        $this->actingAs($admin, 'admin')
            ->post('/admin/products', [
                'name' => 'Tee',
                'description' => 'Cotton',
                'category_id' => $category->id,
                'base_price' => 20,
                'gender' => ProductGender::Unisex->value,
                'variants' => [
                    [
                        'size_id' => $size->id,
                        'color_id' => $color->id,
                        'sku' => 'A-1',
                        'stock_quantity' => 1,
                    ],
                    [
                        'size_id' => $size->id,
                        'color_id' => $color->id,
                        'sku' => 'A-2',
                        'stock_quantity' => 2,
                    ],
                ],
            ])
            ->assertSessionHasErrors('variants.1.size_id');
    }

    public function test_duplicate_sku_is_rejected(): void
    {
        [$admin, $category, $size, $color] = $this->catalog();
        $existing = Product::factory()->create(['category_id' => $category->id]);
        ProductVariant::factory()->create([
            'product_id' => $existing->id,
            'size_id' => $size->id,
            'color_id' => $color->id,
            'sku' => 'USED-SKU',
        ]);

        $size2 = Size::factory()->create(['name' => 'S']);
        $color2 = Color::factory()->create(['name' => 'White']);

        $this->actingAs($admin, 'admin')
            ->post('/admin/products', [
                'name' => 'Second',
                'description' => 'Cotton',
                'category_id' => $category->id,
                'base_price' => 20,
                'gender' => ProductGender::Unisex->value,
                'variants' => [[
                    'size_id' => $size2->id,
                    'color_id' => $color2->id,
                    'sku' => 'USED-SKU',
                    'stock_quantity' => 3,
                ]],
            ])
            ->assertSessionHasErrors('variants.0.sku');
    }

    public function test_edit_preserves_variant_id(): void
    {
        [$admin, $category, $size, $color] = $this->catalog();
        $product = Product::factory()->create(['category_id' => $category->id, 'slug' => 'keep-me']);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => $size->id,
            'color_id' => $color->id,
            'sku' => 'KEEP-1',
            'stock_quantity' => 4,
        ]);

        $this->actingAs($admin, 'admin')
            ->put('/admin/products/keep-me', [
                'name' => $product->name,
                'slug' => 'keep-me',
                'description' => $product->description,
                'category_id' => $category->id,
                'base_price' => $product->base_price,
                'gender' => $product->gender->value,
                'is_active' => '1',
                'variants' => [[
                    'id' => $variant->id,
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'sku' => 'KEEP-1',
                    'stock_quantity' => 9,
                ]],
            ])
            ->assertRedirect();

        $this->assertSame($variant->id, $product->variants()->first()->id);
        $this->assertSame(9, $product->variants()->first()->stock_quantity);
    }

    public function test_image_can_be_deleted(): void
    {
        Storage::fake('public');
        [$admin, $category, $size, $color] = $this->catalog();
        $product = Product::factory()->create(['category_id' => $category->id, 'slug' => 'photo-tee']);
        ProductVariant::factory()->create([
            'product_id' => $product->id,
            'size_id' => $size->id,
            'color_id' => $color->id,
        ]);
        Storage::disk('public')->put('products/'.$product->id.'/old.jpg', 'fake');
        $image = ProductImage::factory()->create([
            'product_id' => $product->id,
            'image_path' => 'products/'.$product->id.'/old.jpg',
            'is_primary' => true,
        ]);

        $this->actingAs($admin, 'admin')
            ->put('/admin/products/photo-tee', [
                'name' => $product->name,
                'slug' => 'photo-tee',
                'description' => $product->description,
                'category_id' => $category->id,
                'base_price' => $product->base_price,
                'gender' => $product->gender->value,
                'remove_image_ids' => [$image->id],
                'variants' => [[
                    'id' => $product->variants()->first()->id,
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'sku' => $product->variants()->first()->sku,
                    'stock_quantity' => 1,
                ]],
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('product_images', ['id' => $image->id]);
        Storage::disk('public')->assertMissing('products/'.$product->id.'/old.jpg');
    }

    public function test_products_index_links_to_existing_create_form(): void
    {
        [$admin] = $this->catalog();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Add product')
            ->assertSee(route('admin.products.create'), false);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('Add product');
    }
}
