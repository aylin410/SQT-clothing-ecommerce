<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\Product;
use App\Support\Catalog\StorefrontProductPresenter;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $sections = collect();

        if (Schema::hasTable('homepage_sections')) {
            $sections = HomepageSection::query()->where('is_active', true)->orderBy('sort_order')->get();
        }

        $featured = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->newArrivals()
            ->limit(4)
            ->get();

        return view('storefront.home', [
            'featured' => StorefrontProductPresenter::cards($featured),
            'hero' => $sections->firstWhere('placement', 'hero'),
            'tiles' => $sections->where('placement', 'tiles')->values(),
            'editorials' => $sections->where('placement', 'editorial')->values(),
            'story' => $sections->firstWhere('placement', 'story'),
        ]);
    }
}
