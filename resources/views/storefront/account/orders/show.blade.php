<x-layouts.account :title="'Order '.$order->reference">
    <p class="text-sm">
        <a href="{{ route('account.orders.index') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to orders</a>
    </p>
    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-3xl font-medium">{{ $order->reference }}</h1>
            <p class="mt-2 text-sm text-muted">Placed {{ $order->created_at->format('d M Y') }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-status-badge :status="$order->payment_status" />
            <x-status-badge :status="$order->status" />
        </div>
    </div>

    @php
        $isCancelled = $order->status === \App\Enums\OrderStatus::Cancelled;
        $reached = match ($order->status) {
            \App\Enums\OrderStatus::Pending => 1,
            \App\Enums\OrderStatus::Paid => 2,
            \App\Enums\OrderStatus::Fulfilled => 3,
            default => 0,
        };
        $steps = [
            ['label' => 'Placed', 'complete' => $reached >= 1],
            ['label' => 'Paid', 'complete' => $reached >= 2],
            ['label' => 'Fulfilled', 'complete' => $reached >= 3],
        ];
    @endphp

    <section class="mt-8 border border-line p-5" aria-label="Order progress">
        @if ($isCancelled)
            <p class="text-sm">This order is cancelled. No further shipping steps are recorded.</p>
        @else
            <ol class="grid gap-3 sm:grid-cols-3">
                @foreach ($steps as $step)
                    <li @class(['border px-3 py-3 text-sm', 'border-ink bg-canvas' => $step['complete'], 'border-line text-muted' => ! $step['complete']])>
                        <p class="text-xs uppercase tracking-[0.14em]">{{ $step['complete'] ? 'Reached' : 'Not reached' }}</p>
                        <p class="mt-1 font-medium">{{ $step['label'] }}</p>
                    </li>
                @endforeach
            </ol>
            <p class="mt-3 text-xs text-muted">Progress reflects the stored order status only.</p>
        @endif
    </section>

    @php
        $shipmentEligible = $order->payment_status === \App\Enums\PaymentStatus::Paid
            && $order->status !== \App\Enums\OrderStatus::Cancelled;
        $shipmentStatus = $order->shipment_status ?? ($shipmentEligible ? \App\Enums\ShipmentStatus::AwaitingShipment : null);
        $shipmentSteps = \App\Enums\ShipmentStatus::cases();
        $shipmentRank = match ($shipmentStatus) {
            \App\Enums\ShipmentStatus::AwaitingShipment => 1,
            \App\Enums\ShipmentStatus::Preparing => 2,
            \App\Enums\ShipmentStatus::Shipped => 3,
            \App\Enums\ShipmentStatus::OutForDelivery => 4,
            \App\Enums\ShipmentStatus::Delivered => 5,
            default => 0,
        };
    @endphp

    @if ($shipmentEligible && $shipmentStatus)
        <section class="mt-8 border border-line p-5" aria-label="Shipment progress">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-medium">Shipment</h2>
                <x-status-badge :status="$shipmentStatus" />
            </div>
            <ol class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ($shipmentSteps as $index => $step)
                    @php $complete = $shipmentRank >= ($index + 1); @endphp
                    <li @class(['border px-3 py-3 text-sm', 'border-ink bg-canvas' => $complete, 'border-line text-muted' => ! $complete])>
                        <p class="text-xs uppercase tracking-[0.14em]">{{ $complete ? 'Reached' : 'Not reached' }}</p>
                        <p class="mt-1 font-medium">{{ $step->label() }}</p>
                    </li>
                @endforeach
            </ol>
            <dl class="mt-4 space-y-2 text-sm">
                @if ($order->shipping_carrier)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Carrier</dt>
                        <dd>{{ $order->shipping_carrier }}</dd>
                    </div>
                @endif
                @if ($order->tracking_number)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Tracking</dt>
                        <dd>{{ $order->tracking_number }}</dd>
                    </div>
                @endif
                @if ($order->estimated_delivery_date)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Estimated delivery</dt>
                        <dd>{{ $order->estimated_delivery_date->format('d M Y') }}</dd>
                    </div>
                @endif
                @if ($order->shipped_at)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Shipped</dt>
                        <dd>{{ $order->shipped_at->format('d M Y H:i') }}</dd>
                    </div>
                @endif
                @if ($order->delivered_at)
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Delivered</dt>
                        <dd>{{ $order->delivered_at->format('d M Y H:i') }}</dd>
                    </div>
                @endif
            </dl>
        </section>
    @endif

    <section class="mt-8">
        <h2 class="text-lg font-medium">Items</h2>
        <ul class="mt-4 divide-y divide-line border-y border-line">
            @foreach ($order->items as $item)
                @php
                    $image = $item->product?->images->firstWhere('is_primary', true) ?? $item->product?->images->first();
                @endphp
                <li class="flex gap-4 py-4">
                    <div class="h-24 w-20 shrink-0 overflow-hidden border border-line bg-canvas">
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
                    <p class="shrink-0 text-sm font-medium">${{ number_format((float) $item->line_total, 2) }}</p>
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

    <section class="mt-8 border border-line p-5 text-sm">
        <h2 class="text-lg font-medium">Shipping address</h2>
        <p class="mt-4 font-medium">{{ $order->shipping_name }}</p>
        <p class="mt-1 text-muted">{{ $order->shipping_phone }}</p>
        <p class="mt-3 text-muted">
            {{ $order->shipping_address_line }}<br>
            {{ $order->shipping_city }} {{ $order->shipping_postal_code }}<br>
            {{ $order->shipping_country }}
        </p>
    </section>

    <div class="mt-8">
        <x-button href="{{ route('shop') }}">Continue shopping</x-button>
    </div>
</x-layouts.account>
