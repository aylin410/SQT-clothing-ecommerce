<?php

namespace Database\Seeders;

use App\Enums\ProductGender;
use App\Enums\ProductSeason;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use App\Support\Media\DemoAssetMap;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Shared demo catalog for every teammate. Safe to rerun: existing slugs are skipped
 * so admin or storefront edits (name, stock, variants) are not overwritten.
 */
class DemoProductSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = Size::query()->where('is_active', true)->get()->keyBy('name');
        $colors = Color::query()->where('is_active', true)->get()->keyBy('name');

        $this->seedIfMissing('classic-cotton-tee', [
            'category' => 't-shirts',
            'name' => 'Classic Cotton T-Shirt',
            'description' => 'A washed cotton crewneck with a relaxed shoulder.',
            'base_price' => 28.00,
            'gender' => ProductGender::Unisex,
            'season' => null,
            'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
            'colors' => ['Black', 'White'],
            'skuPrefix' => 'VEL-TS',
            'stock' => ['Black' => ['XS' => 8, 'S' => 15, 'M' => 20, 'L' => 12, 'XL' => 6], 'White' => ['XS' => 5, 'S' => 10, 'M' => 18, 'L' => 9, 'XL' => 4]],
        ], $sizes, $colors);

        $this->seedIfMissing('relaxed-oxford-shirt', [
            'category' => 'shirts',
            'name' => 'Relaxed Oxford Shirt',
            'description' => 'Soft oxford cloth with a slightly oversized cut.',
            'base_price' => 64.00,
            'gender' => ProductGender::Unisex,
            'season' => null,
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['White', 'Navy'],
            'skuPrefix' => 'VEL-SH',
            'stock' => ['White' => ['S' => 7, 'M' => 11, 'L' => 8, 'XL' => 3], 'Navy' => ['S' => 4, 'M' => 9, 'L' => 6, 'XL' => 2]],
        ], $sizes, $colors);

        $this->seedIfMissing('merino-crew-sweater', [
            'category' => 'sweaters',
            'name' => 'Merino Crew Sweater',
            'description' => 'Fine merino knit for cool mornings.',
            'base_price' => 98.00,
            'gender' => ProductGender::Unisex,
            'season' => ProductSeason::FallWinter,
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['Charcoal', 'Camel'],
            'skuPrefix' => 'VEL-SW',
            'stock' => ['Charcoal' => ['S' => 6, 'M' => 10, 'L' => 7, 'XL' => 3], 'Camel' => ['S' => 5, 'M' => 8, 'L' => 4, 'XL' => 0]],
        ], $sizes, $colors);

        $this->seedIfMissing('wide-leg-trouser', [
            'category' => 'trousers',
            'name' => 'Wide-Leg Trouser',
            'description' => 'Pressed wide-leg trouser with a soft drape.',
            'base_price' => 89.00,
            'gender' => ProductGender::Women,
            'season' => null,
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['Black', 'Stone'],
            'skuPrefix' => 'VEL-TR',
            'stock' => ['Black' => ['S' => 4, 'M' => 8, 'L' => 5, 'XL' => 2], 'Stone' => ['S' => 3, 'M' => 6, 'L' => 4, 'XL' => 1]],
        ], $sizes, $colors);

        $this->seedIfMissing('wool-blend-overcoat', [
            'category' => 'coats',
            'name' => 'Wool-Blend Overcoat',
            'description' => 'A structured coat for Fall / Winter city days.',
            'base_price' => 220.00,
            'gender' => ProductGender::Unisex,
            'season' => ProductSeason::FallWinter,
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['Charcoal', 'Camel'],
            'skuPrefix' => 'VEL-CT',
            'stock' => ['Charcoal' => ['S' => 2, 'M' => 4, 'L' => 3, 'XL' => 1], 'Camel' => ['S' => 1, 'M' => 3, 'L' => 2, 'XL' => 0]],
        ], $sizes, $colors);
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  Collection<string, Size>  $sizes
     * @param  Collection<string, Color>  $colors
     */
    private function seedIfMissing(string $slug, array $definition, $sizes, $colors): void
    {
        if (Product::query()->where('slug', $slug)->exists()) {
            $this->syncDemoImage($slug);

            return;
        }

        $category = Category::query()->where('slug', $definition['category'])->firstOrFail();

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => $definition['name'],
            'slug' => $slug,
            'description' => $definition['description'],
            'base_price' => $definition['base_price'],
            'gender' => $definition['gender'],
            'season' => $definition['season'],
            'is_active' => true,
        ]);

        foreach ($definition['colors'] as $colorName) {
            foreach ($definition['sizes'] as $sizeName) {
                $size = $sizes->get($sizeName);
                $color = $colors->get($colorName);
                if ($size === null || $color === null) {
                    continue;
                }

                $code = strtoupper(substr($colorName, 0, 3)).'-'.$sizeName;
                $product->variants()->create([
                    'size_id' => $size->id,
                    'color_id' => $color->id,
                    'sku' => $definition['skuPrefix'].'-'.$code,
                    'stock_quantity' => $definition['stock'][$colorName][$sizeName] ?? 0,
                    'price_override' => null,
                    'is_active' => true,
                ]);
            }
        }

        $this->syncDemoImage($slug);
    }

    private function syncDemoImage(string $slug): void
    {
        $path = DemoAssetMap::products()[$slug] ?? null;
        if ($path === null) {
            return;
        }

        $product = Product::query()->where('slug', $slug)->first();
        if ($product === null) {
            return;
        }

        $existing = $product->images()->orderByDesc('is_primary')->orderBy('sort_order')->first();
        if ($existing === null) {
            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->name,
                'sort_order' => 1,
                'is_primary' => true,
            ]);

            return;
        }

        if (DemoAssetMap::canReplace($existing->image_path, $path)) {
            $existing->update(['image_path' => $path]);
        }
    }
}
