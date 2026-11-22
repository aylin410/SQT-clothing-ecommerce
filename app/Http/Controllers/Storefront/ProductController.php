<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Catalog\StorefrontProductPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $product = Product::query()
            ->active()
            ->with(['category', 'images', 'variants.size', 'variants.color'])
            ->where('slug', $slug)
            ->first();

        if ($product === null) {
            throw new NotFoundHttpException('Product not found.');
        }

        $variants = $product->variants
            ->filter(fn ($variant): bool => $variant->is_active && $variant->size && $variant->color)
            ->each(fn ($variant) => $variant->setRelation('product', $product))
            ->values();

        $colors = $variants
            ->map(fn ($variant) => $variant->color)
            ->unique('id')
            ->values();

        $selectedColor = $request->string('color')->toString();
        if ($selectedColor === '' || $colors->doesntContain(fn ($color): bool => $color->name === $selectedColor)) {
            $inStockColor = $variants->first(fn ($variant): bool => $variant->isInStock())?->color?->name;
            $selectedColor = $inStockColor ?? $colors->first()?->name ?? '';
        }

        $sizesForColor = $variants
            ->filter(fn ($variant): bool => $variant->color?->name === $selectedColor)
            ->sortBy(fn ($variant): int => (int) $variant->size?->sort_order)
            ->values();

        $selectedSize = $request->string('size')->toString();
        $sizeNames = $sizesForColor->map(fn ($variant) => $variant->size?->name)->filter()->all();
        if ($selectedSize === '' || ! in_array($selectedSize, $sizeNames, true)) {
            $selectedSize = $sizesForColor->first(fn ($variant): bool => $variant->isInStock())?->size?->name
                ?? $sizesForColor->first()?->size?->name
                ?? '';
        }

        $selectedVariant = $variants->first(
            fn ($variant): bool => $variant->color?->name === $selectedColor && $variant->size?->name === $selectedSize,
        );

        $related = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->latest()
            ->limit(4)
            ->get();

        return view('storefront.product', [
            'product' => $product,
            'colors' => $colors,
            'sizesForColor' => $sizesForColor,
            'selectedColor' => $selectedColor,
            'selectedSize' => $selectedSize,
            'selectedVariant' => $selectedVariant,
            'related' => StorefrontProductPresenter::cards($related),
        ]);
    }
}
