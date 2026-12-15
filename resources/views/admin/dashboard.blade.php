<x-layouts.admin title="Overview">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Revenue</p>
            <p class="mt-2 text-3xl font-medium">${{ number_format($revenue, 2) }}</p>
            <p class="mt-1 text-xs text-muted">Paid, non-cancelled orders</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Orders</p>
            <p class="mt-2 text-3xl font-medium">{{ $totalOrders }}</p>
            <p class="mt-1 text-xs text-muted">{{ $pendingOrders }} pending</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Customers</p>
            <p class="mt-2 text-3xl font-medium">{{ $customerCount }}</p>
            <p class="mt-1 text-xs text-muted">Registered storefront accounts</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Active products</p>
            <p class="mt-2 text-3xl font-medium">{{ $activeProducts }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Low stock</p>
            <p class="mt-2 text-3xl font-medium">{{ $lowStockCount }}</p>
            <p class="mt-1 text-xs text-muted">Variants under {{ \App\Services\Admin\StoreAnalytics::LOW_STOCK_THRESHOLD }} units</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Average order</p>
            <p class="mt-2 text-3xl font-medium">${{ number_format($averageOrderValue, 2) }}</p>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3 text-sm">
        <x-button href="{{ route('admin.orders') }}" variant="secondary">Orders</x-button>
        <x-button href="{{ route('admin.customers') }}" variant="secondary">Customers</x-button>
        <x-button href="{{ route('admin.reports') }}" variant="secondary">Reports</x-button>
        <x-button href="{{ route('admin.inventory') }}" variant="secondary">Inventory</x-button>
        <x-button href="{{ route('admin.settings') }}" variant="secondary">Settings</x-button>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        <section>
            <h2 class="text-lg font-medium">Sales (14 days)</h2>
            <div class="mt-4">
                <x-bar-chart :points="$salesTrend" />
            </div>
        </section>
        <section>
            <h2 class="text-lg font-medium">Order status</h2>
            <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                @foreach ($statusDistribution as $row)
                    <li class="flex justify-between px-4 py-3 text-sm">
                        <span>{{ $row->label }}</span>
                        <span class="font-medium">{{ $row->total }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        <section>
            <h2 class="text-lg font-medium">Recent orders</h2>
            @if ($recentOrders->isEmpty())
                <p class="mt-4 border border-dashed border-line bg-paper px-4 py-10 text-center text-sm text-muted">No orders yet. Customer checkout will appear here.</p>
            @else
                <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                    @foreach ($recentOrders as $order)
                        <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm">
                            <div>
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-medium underline-offset-4 hover:underline">{{ $order->reference }}</a>
                                <p class="text-muted">{{ $order->customer_name }} · {{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-status-badge :status="$order->status" />
                                <span>${{ number_format((float) $order->total, 2) }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
        <section>
            <h2 class="text-lg font-medium">Best sellers</h2>
            @if ($bestSellers->isEmpty())
                <p class="mt-4 border border-dashed border-line bg-paper px-4 py-10 text-center text-sm text-muted">No paid sales to rank yet.</p>
            @else
                <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                    @foreach ($bestSellers as $product)
                        <li class="flex justify-between px-4 py-3 text-sm">
                            <span>{{ $product->product_name }}</span>
                            <span class="text-muted">{{ $product->units }} sold</span>
                        </li>
                    @endforeach
                </ul>
            @endif
            <h2 class="mt-8 text-lg font-medium">Low stock</h2>
            @if ($lowStockVariants->isEmpty())
                <p class="mt-4 border border-dashed border-line bg-paper px-4 py-8 text-center text-sm text-muted">No variants below the low-stock threshold.</p>
            @else
                <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                    @foreach ($lowStockVariants as $variant)
                        <li class="flex justify-between px-4 py-3 text-sm">
                            <span>{{ $variant->product?->name }} · {{ $variant->color?->name }} / {{ $variant->size?->name }}</span>
                            <span>{{ $variant->stock_quantity }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-layouts.admin>
