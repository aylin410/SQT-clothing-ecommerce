<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Support\UiPreview\CatalogPreview;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CollectionController extends Controller
{
    public function show(string $slug): View
    {
        $collection = CatalogPreview::collection($slug);

        if ($collection === null) {
            throw new NotFoundHttpException('Preview collection not found.');
        }

        return view('storefront.collection', [
            'collection' => $collection,
            'products' => CatalogPreview::productsInCollection($slug),
        ]);
    }
}
