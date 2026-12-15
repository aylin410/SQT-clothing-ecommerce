<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('storefront.account.dashboard', [
            'user' => $user,
            'recentOrders' => $user->orders()->with('items')->latest()->limit(3)->get(),
            'orderCount' => $user->orders()->count(),
            'defaultAddress' => $user->addresses()->where('is_default', true)->first(),
            'addressCount' => $user->addresses()->count(),
        ]);
    }

    public function profile(Request $request): View
    {
        return view('storefront.account.profile', [
            'user' => $request->user(),
        ]);
    }
}
