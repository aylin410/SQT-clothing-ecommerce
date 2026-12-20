<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\StoreCartItemRequest;
use App\Http\Requests\Storefront\UpdateCartItemRequest;
use App\Models\ProductVariant;
use App\Services\Cart\SessionCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(SessionCart $cart): View
    {
        return view('storefront.cart', [
            'lines' => $cart->lines(),
            'total' => $cart->total(),
        ]);
    }

    public function store(StoreCartItemRequest $request, SessionCart $cart): RedirectResponse
    {
        $added = $this->addToCart($request, $cart);

        if ($added instanceof RedirectResponse) {
            return $added;
        }

        return back()->with('status', 'Added to cart.');
    }

    public function buy(StoreCartItemRequest $request, SessionCart $cart): RedirectResponse
    {
        $variant = ProductVariant::query()->with('product')->findOrFail(
            $request->integer('product_variant_id'),
        );
        $quantity = $request->integer('quantity');

        if ($quantity > $variant->stock_quantity) {
            return back()->with(
                'error',
                $this->stockError($variant->stock_quantity, 0),
            );
        }

        $cart->clear();
        $cart->add($variant, $quantity);

        return redirect()->route('checkout');
    }

    public function update(UpdateCartItemRequest $request, ProductVariant $variant, SessionCart $cart): RedirectResponse
    {
        if ($cart->quantityFor($variant->id) === 0) {
            return redirect()->route('cart')->with('error', 'That item is not in your cart.');
        }

        $quantity = $request->integer('quantity');

        if ($quantity > $variant->stock_quantity) {
            return back()->with(
                'error',
                $this->stockError($variant->stock_quantity, $cart->quantityFor($variant->id)),
            );
        }

        $cart->setQuantity($variant->id, $quantity);

        return redirect()->route('cart')->with('status', 'Cart updated.');
    }

    public function destroy(ProductVariant $variant, SessionCart $cart): RedirectResponse
    {
        $cart->remove($variant->id);

        return redirect()->route('cart')->with('status', 'Item removed.');
    }

    private function addToCart(StoreCartItemRequest $request, SessionCart $cart): ?RedirectResponse
    {
        $variant = ProductVariant::query()->with('product')->findOrFail(
            $request->integer('product_variant_id'),
        );
        $quantity = $request->integer('quantity');
        $inCart = $cart->quantityFor($variant->id);
        $desired = $inCart + $quantity;

        if ($desired > $variant->stock_quantity) {
            return back()->with(
                'error',
                $this->stockError($variant->stock_quantity, $inCart),
            );
        }

        $cart->add($variant, $quantity);

        return null;
    }

    private function stockError(int $stockQuantity, int $inCart): string
    {
        if ($inCart > 0) {
            return "Only {$stockQuantity} in stock for this size and color. Your cart already has {$inCart}.";
        }

        return "Only {$stockQuantity} in stock for this size and color.";
    }
}
