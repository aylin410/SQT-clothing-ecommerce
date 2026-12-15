<?php

namespace App\Support\Catalog;

use App\Models\Product;
use Illuminate\Support\Collection;

final class StorefrontProductPresenter
{
    /**
     * @return array<string, mixed>
     */
    public static function card(Product $product): array
    {
        $image = $product->relationLoaded('images')
            ? ($product->images->firstWhere('is_primary', true) ?? $product->images->first())
            : $product->images()->orderByDesc('is_primary')->orderBy('sort_order')->first();

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $product->name,
            'category_name' => $product->category?->name ?? '',
            'price' => (float) $product->base_price,
            'swatch' => '#e7e5e4',
            'image_url' => $image?->url(),
        ];
    }

    /**
     * @param  Collection<int, Product>  $products
     * @return list<array<string, mixed>>
     */
    public static function cards(Collection $products): array
    {
        return $products->map(fn (Product $product): array => self::card($product))->values()->all();
    }
}
