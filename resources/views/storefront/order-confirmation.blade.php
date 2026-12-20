<x-layouts.storefront title="Order confirmed">
    <div class="mx-auto max-w-3xl px-4 py-10 md:px-6">
        <p class="text-xs uppercase tracking-[0.16em] text-muted">Thank you</p>
        <h1 class="mt-2 text-3xl font-medium">Order confirmed</h1>
        <p class="mt-2 text-sm text-muted">Your simulated payment was approved. Keep this reference for the course demonstration.</p>

        <dl class="mt-8 grid gap-4 border border-line p-6 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-muted">Order reference</dt>
                <dd class="mt-1 font-medium">{{ $order->reference }}</dd>
            </div>
            <div>
                <dt class="text-muted">Order status</dt>
                <dd class="mt-1"><x-status-badge :status="$order->status" /></dd>
            </div>
            <div>
                <dt class="text-muted">Payment status</dt>
                <dd class="mt-1"><x-status-badge :status="$order->payment_status" /></dd>
            </div>
            <div>
                <dt class="text-muted">Total</dt>
                <dd class="mt-1 font-medium">${{ number_format((float) $order->total, 2) }} {{ $order->currency }}</dd>
            </div>
        </dl>

        <section class="mt-8">
            <h2 class="text-lg font-medium">Items</h2>
            <ul class="mt-4 divide-y divide-line border-y border-line">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-4 py-4 text-sm">
                        <div>
                            <p class="font-medium">{{ $item->product_name }}</p>
                            <p class="mt-1 text-muted">{{ $item->color_name }} · {{ $item->size_name }}</p>
                            <p class="mt-1 text-xs uppercase tracking-[0.12em] text-muted">SKU {{ $item->sku }}</p>
                            <p class="mt-1 text-muted">Qty {{ $item->quantity }} · ${{ number_format((float) $item->unit_price, 2) }}</p>
                        </div>
                        <p class="font-medium">${{ number_format((float) $item->line_total, 2) }}</p>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-muted">Subtotal</dt>
                    <dd>${{ number_format((float) $order->subtotal, 2) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-muted">Shipping</dt>
                    <dd>${{ number_format((float) $order->shipping_cost, 2) }}</dd>
                </div>
                <div class="flex justify-between font-medium">
                    <dt>Total</dt>
                    <dd>${{ number_format((float) $order->total, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section class="mt-8 border border-line p-6 text-sm">
            <h2 class="text-lg font-medium">Delivery</h2>
            <p class="mt-4">{{ $order->shipping_name }}</p>
            <p class="mt-1 text-muted">{{ $order->customer_email }}</p>
            <p class="mt-1 text-muted">{{ $order->shipping_phone }}</p>
            <p class="mt-3 text-muted">
                {{ $order->shipping_address_line }}<br>
                {{ $order->shipping_city }} {{ $order->shipping_postal_code }}<br>
                {{ $order->shipping_country }}
            </p>
        </section>

        <div class="mt-8 flex flex-wrap gap-3">
            <x-button href="{{ route('shop') }}">Continue shopping</x-button>
            @auth('web')
                @if (Auth::guard('web')->user()->role === \App\Enums\UserRole::Customer)
                    <x-button href="{{ route('account.orders.show', $order) }}" variant="secondary">View in my orders</x-button>
                @endif
            @endauth
        </div>
    </div>
</x-layouts.storefront>
