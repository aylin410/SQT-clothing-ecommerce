<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\CheckoutException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\Admin\OrderFulfillment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()->with('items')->latest();

        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $payment = $request->query('payment');

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('reference', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('customer_email', 'like', '%'.$search.'%');
            });
        }

        if (is_string($status) && $status !== '' && OrderStatus::tryFrom($status) !== null) {
            $query->where('status', $status);
        }

        if (is_string($payment) && $payment !== '' && PaymentStatus::tryFrom($payment) !== null) {
            $query->where('payment_status', $payment);
        }

        return view('admin.orders.index', [
            'orders' => $query->paginate(15)->withQueryString(),
            'search' => $search,
            'statusFilter' => $status,
            'paymentFilter' => $payment,
            'orderStatuses' => OrderStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
        ]);
    }

    public function show(Order $order, OrderFulfillment $fulfillment): View
    {
        $order->load(['items.product.images']);

        return view('admin.orders.show', [
            'order' => $order,
            'nextStatuses' => $fulfillment->allowedTransitions($order),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order, OrderFulfillment $fulfillment): RedirectResponse
    {
        try {
            $fulfillment->transition($order, OrderStatus::from($request->validated('status')));
        } catch (CheckoutException $exception) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('status', 'Order status updated.');
    }
}
