<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\ProductSeason;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Catalog\StorefrontProductPresenter;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CollectionController extends Controller
{
    public function show(string $slug): View
    {
        $meta = match ($slug) {
            'women' => [
                'slug' => 'women',
                'name' => 'Women',
                'description' => 'Women’s and unisex clothing from the live catalog.',
            ],
            'men' => [
                'slug' => 'men',
                'name' => 'Men',
                'description' => 'Men’s and unisex clothing from the live catalog.',
            ],
            'fall-winter' => [
                'slug' => 'fall-winter',
                'name' => 'Fall / Winter',
                'description' => 'Seasonal layers flagged as Fall / Winter.',
            ],
            'spring-summer' => [
                'slug' => 'spring-summer',
                'name' => 'Spring / Summer',
                'description' => 'Lighter pieces flagged as Spring / Summer.',
            ],
            'new-arrivals' => [
                'slug' => 'new-arrivals',
                'name' => 'New Arrivals',
                'description' => 'Newest active products by catalog date.',
            ],
            default => null,
        };

        if ($meta === null) {
            throw new NotFoundHttpException('Collection not found.');
        }

        $query = Product::query()->active()->with(['category', 'images']);

        $query = match ($slug) {
            'women' => $query->forWomen(),
            'men' => $query->forMen(),
            'fall-winter' => $query->forSeason(ProductSeason::FallWinter),
            'spring-summer' => $query->forSeason(ProductSeason::SpringSummer),
            default => $query->newArrivals(),
        };

        return view('storefront.collection', [
            'collection' => $meta,
            'products' => StorefrontProductPresenter::cards($query->get()),
        ]);
    }
}
