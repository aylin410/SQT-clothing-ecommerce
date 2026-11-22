<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PlaceholderController extends Controller
{
    public function cart(): View
    {
        return view('storefront.placeholders.cart');
    }

    public function wishlist(): View
    {
        return view('storefront.placeholders.wishlist');
    }

    public function checkout(): View
    {
        return view('storefront.placeholders.checkout');
    }

    public function login(): View
    {
        return view('storefront.placeholders.login');
    }

    public function register(): View
    {
        return view('storefront.placeholders.register');
    }

    public function profile(): View
    {
        return view('storefront.placeholders.profile');
    }
}
