<x-layouts.admin :title="'Order '.$order->reference">
    <p class="text-sm">
        <a href="{{ route('admin.orders') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to orders</a>
    </p>

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <p class="text-sm text-muted">{{ $order->created_at->format('d M Y H:i') }} · {{ $order->isGuestOrder() ? 'Guest checkout' : 'Registered customer' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-status-badge :status="$order->payment_status" />
            <x-status-badge :status="$order->status" />
        </div>
    </div>

    @if (count($nextStatuses) > 0)
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-6 flex flex-wrap items-end gap-3 border border-line bg-paper p-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="status">Update status</label>
                <select id="status" name="status" class="border border-line bg-paper px-3 py-2 text-sm">
                    @foreach ($nextStatuses as $status)
                        <option value="{{ $status->value }}">{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-button type="submit">Save status</x-button>
            <p class="text-xs text-muted">Cancellation restores stock once and marks paid orders as refunded.</p>
        </form>
    @endif

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="border border-line bg-paper p-5 text-sm">
            <h2 class="text-lg font-medium">Customer</h2>
            <p class="mt-4 font-medium">{{ $order->customer_name }}</p>
            <p class="mt-1 text-muted">{{ $order->customer_email }}</p>
            @if ($order->user_id)
                <p class="mt-3"><a class="underline-offset-4 hover:underline" href="{{ route('admin.customers.show', $order->user_id) }}">View customer</a></p>
            @endif
        </section>
        <section class="border border-line bg-paper p-5 text-sm">
            <h2 class="text-lg font-medium">Shipping</h2>
            <p class="mt-4 font-medium">{{ $order->shipping_name }}</p>
            <p class="mt-1 text-muted">{{ $order->shipping_phone }}</p>
            <p class="mt-3 text-muted">
                {{ $order->shipping_address_line }}<br>
                {{ $order->shipping_city }} {{ $order->shipping_postal_code }}<br>
                {{ $order->shipping_country }}
            </p>
            @if ($order->payment_status === \App\Enums\PaymentStatus::Paid && $order->status !== \App\Enums\OrderStatus::Cancelled)
                <p class="mt-4">
                    <x-status-badge :status="$order->shipment_status ?? \App\Enums\ShipmentStatus::AwaitingShipment" />
                </p>
                <p class="mt-3"><a class="underline-offset-4 hover:underline" href="{{ route('admin.shipments.show', $order) }}">Manage shipment</a></p>
            @endif
    </div>

    <section class="mt-8">
        <h2 class="text-lg font-medium">Items</h2>
        <ul class="mt-4 divide-y divide-line border border-line bg-paper">
            @foreach ($order->items as $item)
                @php
                    $image = $item->product?->images->firstWhere('is_primary', true) ?? $item->product?->images->first();
                @endphp
                <li class="flex gap-4 px-4 py-4">
                    <div class="h-20 w-16 shrink-0 overflow-hidden border border-line bg-canvas">
                        @if ($image)
                            <img src="{{ $image->url() }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="min-w-0 flex-1 text-sm">
                        <p class="font-medium">{{ $item->product_name }}</p>
                        <p class="mt-1 text-muted">{{ $item->color_name }} · {{ $item->size_name }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.12em] text-muted">SKU {{ $item->sku }}</p>
                        <p class="mt-1 text-muted">Qty {{ $item->quantity }} · ${{ number_format((float) $item->unit_price, 2) }}</p>
                    </div>
                    <p class="text-sm font-medium">${{ number_format((float) $item->line_total, 2) }}</p>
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
                <dt>Total ({{ $order->currency }})</dt>
                <dd>${{ number_format((float) $order->total, 2) }}</dd>
            </div>
        </dl>
    </section>
</x-layouts.admin>
