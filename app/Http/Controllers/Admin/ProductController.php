<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPreview\CatalogPreview;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => CatalogPreview::products(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'mode' => 'create',
            'product' => null,
            'categories' => CatalogPreview::categories(),
            'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
            'colors' => ['Black', 'White', 'Stone', 'Navy', 'Camel'],
        ]);
    }

    public function edit(string $slug): View
    {
        $product = CatalogPreview::product($slug);

        if ($product === null) {
            throw new NotFoundHttpException('Preview product not found.');
        }

        return view('admin.products.form', [
            'mode' => 'edit',
            'product' => $product,
            'categories' => CatalogPreview::categories(),
            'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
            'colors' => ['Black', 'White', 'Stone', 'Navy', 'Camel'],
        ]);
    }
}
