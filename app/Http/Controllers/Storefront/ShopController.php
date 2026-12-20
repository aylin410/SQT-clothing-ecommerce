<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Catalog\CategoryHierarchy;
use App\Support\Catalog\StorefrontProductPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('q')->toString();
        $categorySlug = $request->string('category')->toString() ?: null;
        $sort = $request->string('sort')->toString() ?: 'featured';

        $all = CategoryHierarchy::load();
        $nav = CategoryHierarchy::flatten($all, true)
            ->reject(fn ($category): bool => $category->slug === 'clothing');

        $query = Product::query()->active()->with(['category', 'images']);

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug) {
            $category = $all->firstWhere('slug', $categorySlug);
            if ($category) {
                $query->whereIn('category_id', CategoryHierarchy::descendantAndSelfIds((int) $category->id, $all));
            }
        }

        $query = match ($sort) {
            'price-asc' => $query->orderBy('base_price'),
            'price-desc' => $query->orderByDesc('base_price'),
            default => $query->latest(),
        };

        $products = $query->get();

        return view('storefront.shop', [
            'products' => StorefrontProductPresenter::cards($products),
            'categories' => $nav->map(fn ($category): array => [
                'slug' => $category->slug,
                'name' => str_repeat('— ', (int) $category->getAttribute('depth')).$category->name,
            ])->all(),
            'query' => $search,
            'selectedCategory' => $categorySlug,
            'sort' => $sort,
        ]);
    }
}
