<x-layouts.admin title="Reports">
    <form method="GET" action="{{ route('admin.reports') }}" class="mb-8 flex flex-wrap items-end gap-3">
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="from">From</label>
            <input id="from" type="date" name="from" value="{{ $from }}" class="w-full border border-line bg-paper px-3 py-2 text-sm sm:w-auto">
        </div>
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="to">To</label>
            <input id="to" type="date" name="to" value="{{ $to }}" class="w-full border border-line bg-paper px-3 py-2 text-sm sm:w-auto">
        </div>
        <x-button type="submit" variant="secondary">Apply</x-button>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Revenue</p>
            <p class="mt-2 text-3xl font-medium">${{ number_format($revenue, 2) }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Paid orders</p>
            <p class="mt-2 text-3xl font-medium">{{ $orderCount }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Average order</p>
            <p class="mt-2 text-3xl font-medium">${{ number_format($averageOrderValue, 2) }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">All orders</p>
            <p class="mt-2 text-3xl font-medium">{{ $totalOrders }}</p>
        </div>
    </div>

    <section class="mt-10">
        <h2 class="text-lg font-medium">Sales over time</h2>
        <div class="mt-4">
            <x-bar-chart :points="$salesTrend" />
        </div>
    </section>

    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        <section>
            <h2 class="text-lg font-medium">Best-selling products</h2>
            @if ($bestSellers->isEmpty())
                <p class="mt-4 border border-dashed border-line bg-paper px-4 py-10 text-center text-sm text-muted">No paid sales in this period.</p>
            @else
                <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                    @foreach ($bestSellers as $product)
                        <li class="flex justify-between px-4 py-3 text-sm">
                            <span>{{ $product->product_name }}</span>
                            <span class="text-muted">{{ $product->units }} · ${{ number_format((float) $product->revenue, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
        <section>
            <h2 class="text-lg font-medium">Order status</h2>
            <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                @foreach ($statusDistribution as $row)
                    <li class="flex justify-between px-4 py-3 text-sm">
                        <span>{{ $row->label }}</span>
                        <span>{{ $row->total }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <section class="mt-10">
        <h2 class="text-lg font-medium">Low-stock inventory</h2>
        @if ($lowStockVariants->isEmpty())
            <p class="mt-4 border border-dashed border-line bg-paper px-4 py-10 text-center text-sm text-muted">No variants are below the low-stock threshold.</p>
        @else
            <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                @foreach ($lowStockVariants as $variant)
                    <li class="flex justify-between px-4 py-3 text-sm">
                        <span>{{ $variant->product?->name }} · {{ $variant->sku }}</span>
                        <span>{{ $variant->stock_quantity }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layouts.admin>
