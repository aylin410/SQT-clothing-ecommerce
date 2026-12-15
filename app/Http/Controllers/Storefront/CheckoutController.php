<?php

namespace App\Http\Controllers\Storefront;

use App\Enums\UserRole;
use App\Exceptions\CheckoutException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\PlaceOrderRequest;
use App\Models\Order;
use App\Services\Checkout\CheckoutService;
use App\Services\Checkout\CheckoutSession;
use App\Services\Checkout\PlaceOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request, CheckoutService $checkout): View|RedirectResponse
    {
        $user = $request->user();

        if ($user !== null && $user->role !== UserRole::Customer) {
            abort(403, 'Customer access required.');
        }

        if ($checkout->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty. Add items before checkout.');
        }

        $issue = $checkout->blockingIssue();

        if ($issue !== null) {
            return redirect()->route('cart')->with('error', $issue);
        }

        if ($user === null) {
            $request->session()->put('url.intended', route('checkout'));
        }

        $quote = $checkout->quote();
        $placementKey = $request->session()->get(CheckoutSession::PLACEMENT_KEY);

        if (! is_string($placementKey) || strlen($placementKey) !== 64) {
            $placementKey = bin2hex(random_bytes(32));
            $request->session()->put(CheckoutSession::PLACEMENT_KEY, $placementKey);
        }

        $request->session()->put(CheckoutSession::QUOTE_FINGERPRINT, $quote->fingerprint());

        $addresses = $user?->addresses()->orderByDesc('is_default')->latest()->get() ?? collect();
        $defaultAddress = $addresses->firstWhere('is_default', true) ?? $addresses->first();
        $selectedAddressId = old('saved_address_id', $defaultAddress?->id);
        $selectedAddress = $addresses->firstWhere('id', (int) $selectedAddressId) ?? $defaultAddress;

        return view('storefront.checkout', [
            'quote' => $quote,
            'isGuest' => $user === null,
            'placementKey' => $placementKey,
            'addresses' => $addresses,
            'selectedAddressId' => $selectedAddressId,
            'customerName' => old('customer_name', $user?->name ?? ''),
            'customerEmail' => old('customer_email', $user?->email ?? ''),
            'shippingName' => old('shipping_name', $selectedAddress?->recipient_name ?? $user?->name ?? ''),
            'shippingPhone' => old('shipping_phone', $selectedAddress?->phone ?? ''),
            'shippingAddressLine' => old('shipping_address_line', $selectedAddress?->address_line ?? ''),
            'shippingCity' => old('shipping_city', $selectedAddress?->city ?? ''),
            'shippingPostalCode' => old('shipping_postal_code', $selectedAddress?->postal_code ?? ''),
            'shippingCountry' => old('shipping_country', $selectedAddress?->country ?? 'United States'),
        ]);
    }

    public function store(PlaceOrderRequest $request, PlaceOrderService $orders): RedirectResponse
    {
        try {
            $order = $orders->place($request, $request->payload());
        } catch (CheckoutException $exception) {
            return redirect()
                ->route('checkout')
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('checkout.confirmation', $order);
    }

    public function confirmation(Request $request, Order $order, PlaceOrderService $orders): View
    {
        if (! $orders->canViewConfirmation($request, $order)) {
            abort(403);
        }

        $order->load('items');

        return view('storefront.order-confirmation', [
            'order' => $order,
        ]);
    }
}
