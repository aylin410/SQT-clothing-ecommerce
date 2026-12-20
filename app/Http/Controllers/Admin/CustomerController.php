<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', 'all');

        $base = User::query()->where('role', UserRole::Customer);

        $todayStart = now()->timezone(config('app.timezone'))->startOfDay();
        $todayEnd = now()->timezone(config('app.timezone'))->endOfDay();

        $summary = [
            'total' => (clone $base)->count(),
            'today' => (clone $base)->whereBetween('created_at', [$todayStart, $todayEnd])->count(),
            'with_orders' => (clone $base)->has('orders')->count(),
            'without_orders' => (clone $base)->doesntHave('orders')->count(),
        ];

        $customers = (clone $base)
            ->withCount('orders')
            ->withMax('orders as last_order_at', 'created_at')
            ->withSum([
                'orders as spent' => function ($query): void {
                    $query
                        ->where('status', '!=', OrderStatus::Cancelled)
                        ->where('payment_status', PaymentStatus::Paid);
                },
            ], 'total')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($filter === 'today', fn ($query) => $query->whereBetween('created_at', [$todayStart, $todayEnd]))
            ->when($filter === 'with_orders', fn ($query) => $query->has('orders'))
            ->when($filter === 'without_orders', fn ($query) => $query->doesntHave('orders'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'search' => $search,
            'filter' => $filter,
            'summary' => $summary,
        ]);
    }

    public function show(User $customer): View
    {
        abort_unless($customer->role === UserRole::Customer, 404);

        $customer->load(['addresses']);
        $orders = $customer->orders()->with('items')->latest()->paginate(10);
        $spent = (float) $customer->orders()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->where('payment_status', PaymentStatus::Paid)
            ->sum('total');

        return view('admin.customers.show', [
            'customer' => $customer,
            'orders' => $orders,
            'spent' => $spent,
            'orderCount' => $customer->orders()->count(),
        ]);
    }
}
