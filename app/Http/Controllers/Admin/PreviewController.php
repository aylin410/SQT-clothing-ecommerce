<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\UiPreview\CatalogPreview;
use Illuminate\View\View;

class PreviewController extends Controller
{
    public function categories(): View
    {
        return view('admin.categories', [
            'categories' => CatalogPreview::categories(),
        ]);
    }

    public function inventory(): View
    {
        return view('admin.inventory', [
            'products' => CatalogPreview::products(),
        ]);
    }

    public function orders(): View
    {
        return view('admin.orders');
    }

    public function customers(): View
    {
        return view('admin.customers');
    }

    public function reports(): View
    {
        return view('admin.reports');
    }

    public function settings(): View
    {
        return view('admin.settings');
    }
}
