<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Support\UiPreview\CatalogPreview;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CategoryController extends Controller
{
    public function show(string $slug): View
    {
        $category = CatalogPreview::category($slug);

        if ($category === null || ! ($category['is_active'] ?? false)) {
            throw new NotFoundHttpException('Preview category not found.');
        }

        return view('storefront.category', [
            'category' => $category,
            'products' => CatalogPreview::productsInCategory($slug),
        ]);
    }
}
