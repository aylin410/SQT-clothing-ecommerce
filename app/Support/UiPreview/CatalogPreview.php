<?php

namespace App\Support\UiPreview;

/**
 * Static layout samples for Phase 1A UI previews.
 * This is not a product catalog and is not loaded from MySQL.
 * Phase 1B should replace these arrays with Eloquent models.
 */
final class CatalogPreview
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function categories(): array
    {
        return [
            ['slug' => 't-shirts', 'name' => 'T-Shirts', 'description' => 'Essential cotton layers.', 'is_active' => true, 'sort_order' => 1],
            ['slug' => 'shirts', 'name' => 'Shirts', 'description' => 'Clean lines for work and weekends.', 'is_active' => true, 'sort_order' => 2],
            ['slug' => 'trousers', 'name' => 'Trousers', 'description' => 'Tailored and easy fits.', 'is_active' => true, 'sort_order' => 3],
            ['slug' => 'outerwear', 'name' => 'Outerwear', 'description' => 'Light jackets and coats.', 'is_active' => true, 'sort_order' => 4],
            ['slug' => 'archive', 'name' => 'Archive', 'description' => 'Inactive sample — must not appear in the Products dropdown.', 'is_active' => false, 'sort_order' => 99],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function activeCategories(): array
    {
        $categories = array_values(array_filter(
            self::categories(),
            fn (array $category): bool => (bool) $category['is_active'],
        ));

        usort($categories, fn (array $a, array $b): int => $a['sort_order'] <=> $b['sort_order']);

        return $categories;
    }

    /**
     * @return array<string, array{slug: string, name: string, description: string}>
     */
    public static function collections(): array
    {
        return [
            'women' => [
                'slug' => 'women',
                'name' => 'Women',
                'description' => 'Women’s clothing. Collection membership will be stored with the catalog in a later phase; this page filters sample presentation data only.',
            ],
            'men' => [
                'slug' => 'men',
                'name' => 'Men',
                'description' => 'Men’s clothing. Final gender/collection classification will be implemented with the MySQL catalog.',
            ],
            'fall-winter' => [
                'slug' => 'fall-winter',
                'name' => 'Fall / Winter',
                'description' => 'Seasonal layers for cooler months. Season flags are preview-only until catalog fields exist.',
            ],
            'new-arrivals' => [
                'slug' => 'new-arrivals',
                'name' => 'New Arrivals',
                'description' => 'Recently added pieces. Recency will use created_at once products are persisted.',
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function collection(string $slug): ?array
    {
        return self::collections()[$slug] ?? null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function productsInCollection(string $slug): array
    {
        return array_values(array_filter(
            self::products(),
            fn (array $product): bool => in_array($slug, $product['collections'], true),
        ));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function products(): array
    {
        return [
            self::item('classic-cotton-tee', 'Classic Cotton T-Shirt', 't-shirts', 28.00, ['S', 'M', 'L', 'XL'], ['Black', 'White', 'Stone'], '#d6d3d1', ['women', 'new-arrivals']),
            self::item('relaxed-oxford-shirt', 'Relaxed Oxford Shirt', 'shirts', 64.00, ['S', 'M', 'L'], ['White', 'Navy'], '#e7e5e4', ['men', 'new-arrivals']),
            self::item('wide-leg-trouser', 'Wide-Leg Trouser', 'trousers', 89.00, ['XS', 'S', 'M', 'L'], ['Black', 'Camel'], '#a8a29e', ['women', 'fall-winter']),
            self::item('wool-blend-overcoat', 'Wool-Blend Overcoat', 'outerwear', 220.00, ['S', 'M', 'L'], ['Charcoal', 'Camel'], '#78716c', ['men', 'women', 'fall-winter']),
            self::item('ribbed-tank', 'Ribbed Tank', 't-shirts', 22.00, ['XS', 'S', 'M'], ['Ivory', 'Black'], '#f5f5f4', ['women']),
            self::item('linen-overshirt', 'Linen Overshirt', 'shirts', 78.00, ['S', 'M', 'L', 'XL'], ['Sage', 'Sand'], '#d6d3c7', ['men', 'fall-winter']),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function featured(): array
    {
        return array_slice(self::products(), 0, 4);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function product(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function category(string $slug): ?array
    {
        foreach (self::categories() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function productsInCategory(string $slug): array
    {
        return array_values(array_filter(
            self::products(),
            fn (array $product): bool => $product['category_slug'] === $slug,
        ));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function shop(?string $query = null, ?string $category = null, string $sort = 'featured'): array
    {
        $items = self::products();

        if (filled($category)) {
            $items = array_values(array_filter(
                $items,
                fn (array $product): bool => $product['category_slug'] === $category,
            ));
        }

        if (filled($query)) {
            $needle = mb_strtolower((string) $query);
            $items = array_values(array_filter(
                $items,
                fn (array $product): bool => str_contains(mb_strtolower($product['name']), $needle),
            ));
        }

        if ($sort === 'price-asc') {
            usort($items, fn (array $a, array $b): int => $a['price'] <=> $b['price']);
        } elseif ($sort === 'price-desc') {
            usort($items, fn (array $a, array $b): int => $b['price'] <=> $a['price']);
        }

        return $items;
    }

    /**
     * @param  list<string>  $sizes
     * @param  list<string>  $colors
     * @param  list<string>  $collections
     * @return array<string, mixed>
     */
    private static function item(
        string $slug,
        string $name,
        string $categorySlug,
        float $price,
        array $sizes,
        array $colors,
        string $swatch,
        array $collections = [],
    ): array {
        $category = collect(self::categories())->firstWhere('slug', $categorySlug);

        $variants = [];
        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                $variants[] = [
                    'color' => $color,
                    'size' => $size,
                    'stock' => 8,
                ];
            }
        }

        return [
            'slug' => $slug,
            'name' => $name,
            'category_slug' => $categorySlug,
            'category_name' => $category['name'] ?? 'Clothing',
            'price' => $price,
            'description' => 'A considered wardrobe piece designed with a quiet silhouette, natural fabrics, and everyday ease. Sample copy for layout preview only.',
            'sizes' => $sizes,
            'colors' => $colors,
            'swatch' => $swatch,
            'collections' => $collections,
            'variants' => $variants,
            'images' => [$swatch, self::shiftTone($swatch), '#e7e5e4'],
        ];
    }

    private static function shiftTone(string $hex): string
    {
        return $hex === '#f5f5f4' ? '#d6d3d1' : '#f5f5f4';
    }
}
