<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Support\UiPreview\CatalogPreview;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $product = CatalogPreview::product($slug);

        if ($product === null) {
            throw new NotFoundHttpException('Preview product not found.');
        }

        return view('storefront.product', [
            'product' => $product,
            'related' => array_values(array_filter(
                CatalogPreview::products(),
                fn (array $item): bool => $item['slug'] !== $slug,
            )),
            'selectedSize' => $request->string('size')->toString(),
            'selectedColor' => $request->string('color')->toString(),
        ]);
    }
}
