<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Support\UiPreview\CatalogPreview;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = $request->string('q')->toString();
        $category = $request->string('category')->toString() ?: null;
        $sort = $request->string('sort')->toString() ?: 'featured';

        return view('storefront.shop', [
            'products' => CatalogPreview::shop($query ?: null, $category, $sort),
            'categories' => CatalogPreview::activeCategories(),
            'query' => $query,
            'selectedCategory' => $category,
            'sort' => $sort,
        ]);
    }
}
