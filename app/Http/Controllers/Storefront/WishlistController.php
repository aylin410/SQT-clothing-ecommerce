<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Wishlist\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(WishlistService $wishlist): View
    {
        return view('storefront.wishlist', [
            'products' => $wishlist->products(),
        ]);
    }

    public function toggle(Product $product, WishlistService $wishlist): RedirectResponse
    {
        $added = $wishlist->toggle($product);

        return back()->with('status', $added ? 'Saved to your wishlist.' : 'Removed from your wishlist.');
    }

    public function destroy(Product $product, WishlistService $wishlist): RedirectResponse
    {
        $wishlist->remove($product);

        return redirect()->route('wishlist')->with('status', 'Removed from your wishlist.');
    }
}
