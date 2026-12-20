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
 * Task 10D catalog expansion. Idempotent: existing slugs are skipped without
 * overwriting stock, variants, or admin edits. Shared Git photos are attached
 * when missing and when the current path is a replaceable demo asset.
 */
class CatalogExpansionSeeder extends Seeder
{
    public const EXPANSION_SLUGS = [
        'high-rise-straight-jean',
        'slim-tapered-jean',
        'low-profile-canvas-sneaker',
        'suede-penny-loafer',
        'woven-crossbody-bag',
        'linen-pull-on-short',
        'fluid-midi-dress',
        'relaxed-chambray-blouse',
        'silk-blend-camisole-blouse',
        'striped-jersey-tee',
    ];

    public function run(): void
    {
        $database = (string) config('database.connections.'.config('database.default').'.database');
        if ($this->command !== null && $database !== 'sqt_clothing_ecommerce' && ! str_ends_with($database, '_test')) {
            $this->command->error("Aborting catalog expansion: expected sqt_clothing_ecommerce, found {$database}.");

            return;
        }

        $this->seedExpansionSizes();

        $sizes = Size::query()->where('is_active', true)->get()->keyBy('name');
        $colors = Color::query()->where('is_active', true)->get()->keyBy('name');

        foreach ($this->definitions() as $slug => $definition) {
            $this->seedIfMissing($slug, $definition, $sizes, $colors);
        }

        $created = Product::query()->whereIn('slug', self::EXPANSION_SLUGS)->count();
        $this->command?->info("Catalog expansion: {$created}/".count(self::EXPANSION_SLUGS).' expansion products present.');
    }

    private function seedExpansionSizes(): void
    {
        $sizes = [
            ['name' => 'One Size', 'sort_order' => 0],
            ['name' => '8', 'sort_order' => 10],
            ['name' => '9', 'sort_order' => 11],
            ['name' => '10', 'sort_order' => 12],
            ['name' => '11', 'sort_order' => 13],
            ['name' => '12', 'sort_order' => 14],
        ];

        foreach ($sizes as $size) {
            Size::query()->updateOrCreate(
                ['name' => $size['name']],
                ['sort_order' => $size['sort_order'], 'is_active' => true],
            );
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function definitions(): array
    {
        return [
            'high-rise-straight-jean' => [
                'category' => 'jeans',
                'name' => 'High-Rise Straight Jean',
                'description' => 'Rigid denim with a high rise and straight leg for clean everyday lines.',
                'base_price' => 96.00,
                'gender' => ProductGender::Women,
                'season' => null,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Black', 'Stone'],
                'skuPrefix' => 'VEL-JN-HR',
                'stock' => ['Black' => ['S' => 6, 'M' => 9, 'L' => 7, 'XL' => 4], 'Stone' => ['S' => 5, 'M' => 8, 'L' => 6, 'XL' => 3]],
            ],
            'slim-tapered-jean' => [
                'category' => 'jeans',
                'name' => 'Slim Tapered Jean',
                'description' => 'Mid-weight denim with a slim thigh and tapered ankle.',
                'base_price' => 92.00,
                'gender' => ProductGender::Men,
                'season' => null,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Navy', 'Charcoal'],
                'skuPrefix' => 'VEL-JN-SL',
                'stock' => ['Navy' => ['S' => 4, 'M' => 10, 'L' => 8, 'XL' => 5], 'Charcoal' => ['S' => 3, 'M' => 7, 'L' => 6, 'XL' => 2]],
            ],
            'low-profile-canvas-sneaker' => [
                'category' => 'low-top-sneakers',
                'name' => 'Low-Profile Canvas Sneaker',
                'description' => 'Lightweight canvas upper with a cushioned insole for daily walks.',
                'base_price' => 88.00,
                'gender' => ProductGender::Unisex,
                'season' => ProductSeason::SpringSummer,
                'sizes' => ['8', '9', '10', '11'],
                'colors' => ['White', 'Sage'],
                'skuPrefix' => 'VEL-SN-LP',
                'stock' => ['White' => ['8' => 4, '9' => 8, '10' => 10, '11' => 6], 'Sage' => ['8' => 3, '9' => 6, '10' => 7, '11' => 4]],
            ],
            'suede-penny-loafer' => [
                'category' => 'loafers',
                'name' => 'Suede Penny Loafer',
                'description' => 'Soft suede slip-on with a classic penny strap and flexible sole.',
                'base_price' => 132.00,
                'gender' => ProductGender::Men,
                'season' => null,
                'sizes' => ['9', '10', '11', '12'],
                'colors' => ['Camel', 'Navy'],
                'skuPrefix' => 'VEL-LF-SD',
                'stock' => ['Camel' => ['9' => 3, '10' => 5, '11' => 4, '12' => 2], 'Navy' => ['9' => 2, '10' => 4, '11' => 3, '12' => 1]],
            ],
            'woven-crossbody-bag' => [
                'category' => 'crossbody-bags',
                'name' => 'Woven Crossbody Bag',
                'description' => 'Compact woven body with an adjustable strap and magnetic closure.',
                'base_price' => 78.00,
                'gender' => ProductGender::Women,
                'season' => ProductSeason::SpringSummer,
                'sizes' => ['One Size'],
                'colors' => ['Stone', 'Black'],
                'skuPrefix' => 'VEL-BG-XB',
                'stock' => ['Stone' => ['One Size' => 14], 'Black' => ['One Size' => 11]],
            ],
            'linen-pull-on-short' => [
                'category' => 'shorts',
                'name' => 'Linen Pull-On Short',
                'description' => 'Breathable linen blend with an elastic waist and side pockets.',
                'base_price' => 58.00,
                'gender' => ProductGender::Unisex,
                'season' => ProductSeason::SpringSummer,
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Ivory', 'Sage'],
                'skuPrefix' => 'VEL-SH-LN',
                'stock' => ['Ivory' => ['S' => 5, 'M' => 9, 'L' => 8, 'XL' => 4], 'Sage' => ['S' => 4, 'M' => 7, 'L' => 6, 'XL' => 3]],
            ],
            'fluid-midi-dress' => [
                'category' => 'midi-dresses',
                'name' => 'Fluid Midi Dress',
                'description' => 'Bias-cut midi dress with a soft drape and adjustable waist tie.',
                'base_price' => 118.00,
                'gender' => ProductGender::Women,
                'season' => ProductSeason::SpringSummer,
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Ivory', 'Black'],
                'skuPrefix' => 'VEL-DR-MD',
                'stock' => ['Ivory' => ['XS' => 3, 'S' => 6, 'M' => 8, 'L' => 5], 'Black' => ['XS' => 2, 'S' => 5, 'M' => 7, 'L' => 4]],
            ],
            'relaxed-chambray-blouse' => [
                'category' => 'blouses',
                'name' => 'Relaxed Chambray Blouse',
                'description' => 'Light chambray with a relaxed collar and single chest pocket.',
                'base_price' => 72.00,
                'gender' => ProductGender::Women,
                'season' => ProductSeason::SpringSummer,
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Ivory', 'Navy'],
                'skuPrefix' => 'VEL-BL-CH',
                'stock' => ['Ivory' => ['XS' => 4, 'S' => 7, 'M' => 9, 'L' => 5], 'Navy' => ['XS' => 3, 'S' => 6, 'M' => 8, 'L' => 4]],
            ],
            'silk-blend-camisole-blouse' => [
                'category' => 'blouses',
                'name' => 'Silk-Blend Camisole Blouse',
                'description' => 'Fine silk-blend camisole with a soft sheen for layering or evening.',
                'base_price' => 68.00,
                'gender' => ProductGender::Women,
                'season' => null,
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Black', 'Stone'],
                'skuPrefix' => 'VEL-BL-SK',
                'stock' => ['Black' => ['XS' => 5, 'S' => 8, 'M' => 10, 'L' => 6], 'Stone' => ['XS' => 4, 'S' => 7, 'M' => 9, 'L' => 5]],
            ],
            'striped-jersey-tee' => [
                'category' => 't-shirts',
                'name' => 'Striped Jersey Tee',
                'description' => 'Breton-inspired stripes on soft jersey cotton with a crew neck.',
                'base_price' => 34.00,
                'gender' => ProductGender::Unisex,
                'season' => ProductSeason::SpringSummer,
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Navy', 'White'],
                'skuPrefix' => 'VEL-TS-ST',
                'stock' => ['Navy' => ['XS' => 4, 'S' => 9, 'M' => 12, 'L' => 8, 'XL' => 3], 'White' => ['XS' => 3, 'S' => 8, 'M' => 11, 'L' => 7, 'XL' => 2]],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $definition
     * @param  Collection<string, Size>  $sizes
     * @param  Collection<string, Color>  $colors
     */
    private function seedIfMissing(string $slug, array $definition, Collection $sizes, Collection $colors): void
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

                $code = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $colorName) ?? 'CLR', 0, 3)).'-'.$sizeName;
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
