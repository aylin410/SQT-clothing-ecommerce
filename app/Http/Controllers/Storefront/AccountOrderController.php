<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountOrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('storefront.account.orders.index', [
            'orders' => $request->user()
                ->orders()
                ->with(['items.product.images'])
                ->latest()
                ->get(),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load(['items.product.images']);

        return view('storefront.account.orders.show', [
            'order' => $order,
        ]);
    }
}
