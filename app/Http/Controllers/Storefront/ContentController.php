<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function about(): View
    {
        return view('storefront.content.about');
    }

    public function contact(): View
    {
        return view('storefront.content.contact');
    }

    public function faq(): View
    {
        return view('storefront.content.faq');
    }

    public function shipping(): View
    {
        return view('storefront.content.shipping');
    }
}
