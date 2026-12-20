<x-layouts.admin :title="'Shipment '.$order->reference">
    <p class="text-sm">
        <a href="{{ route('admin.shipments.index') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to shipping</a>
        <span class="text-muted"> · </span>
        <a href="{{ route('admin.orders.show', $order) }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">View order</a>
    </p>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <x-status-badge :status="$current" />
        <x-status-badge :status="$order->payment_status" />
        <x-status-badge :status="$order->status" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="border border-line bg-paper p-5 text-sm">
            <h2 class="text-lg font-medium">Destination</h2>
            <p class="mt-4 font-medium">{{ $order->shipping_name }}</p>
            <p class="mt-1 text-muted">{{ $order->customer_name }}{{ $order->isGuestOrder() ? ' (guest)' : '' }}</p>
            <p class="mt-1 text-muted">{{ $order->shipping_phone }}</p>
            <p class="mt-3 text-muted">
                {{ $order->shipping_address_line }}<br>
                {{ $order->shipping_city }} {{ $order->shipping_postal_code }}<br>
                {{ $order->shipping_country }}
            </p>
        </section>
        <section class="border border-line bg-paper p-5 text-sm">
            <h2 class="text-lg font-medium">Shipment details</h2>
            <form method="POST" action="{{ route('admin.shipments.update', $order) }}" class="mt-4 space-y-3">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="details">
                <div>
                    <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="shipping_carrier">Carrier</label>
                    <input id="shipping_carrier" name="shipping_carrier" value="{{ old('shipping_carrier', $order->shipping_carrier) }}" class="w-full border border-line bg-paper px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="tracking_number">Tracking number</label>
                    <input id="tracking_number" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}" class="w-full border border-line bg-paper px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="estimated_delivery_date">Estimated delivery</label>
                    <input id="estimated_delivery_date" type="date" name="estimated_delivery_date" value="{{ old('estimated_delivery_date', $order->estimated_delivery_date?->format('Y-m-d')) }}" class="w-full border border-line bg-paper px-3 py-2 text-sm">
                </div>
                <x-button type="submit" variant="secondary">Save details</x-button>
                <p class="text-xs text-muted">Carrier and tracking are recorded for the demonstration and are not sent to a logistics provider.</p>
            </form>
        </section>
    </div>

    @if (count($nextStatuses) > 0)
        <section class="mt-8 border border-line bg-paper p-5">
            <h2 class="text-lg font-medium">Advance status</h2>
            <p class="mt-2 text-sm text-muted">Progression is Awaiting shipment → Preparing → Shipped → Out for delivery → Delivered. Marking delivered fulfills a paid order.</p>
            <div class="mt-4 flex flex-wrap gap-3">
                @foreach ($nextStatuses as $status)
                    <form method="POST" action="{{ route('admin.shipments.update', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="advance">
                        <input type="hidden" name="shipment_status" value="{{ $status->value }}">
                        <x-button type="submit">Mark as {{ $status->label() }}</x-button>
                    </form>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-8">
        <h2 class="text-lg font-medium">Status history</h2>
        @if ($order->shipmentEvents->isEmpty())
            <p class="mt-4 border border-dashed border-line bg-paper px-4 py-8 text-center text-sm text-muted">No shipment events are recorded for this order yet.</p>
        @else
            <ol class="mt-4 divide-y divide-line border border-line bg-paper">
                @foreach ($order->shipmentEvents as $event)
                    <li class="px-4 py-3 text-sm">
                        <p class="font-medium">{{ $event->from_status?->label() ?? '—' }} → {{ $event->to_status->label() }}</p>
                        <p class="text-muted">{{ $event->actor?->name ?? 'Administrator' }} · {{ $event->created_at->format('d M Y H:i') }}</p>
                    </li>
                @endforeach
            </ol>
        @endif
        @if ($order->shipped_at || $order->delivered_at)
            <p class="mt-4 text-sm text-muted">
                @if ($order->shipped_at)
                    Shipped {{ $order->shipped_at->format('d M Y H:i') }}.
                @endif
                @if ($order->delivered_at)
                    Delivered {{ $order->delivered_at->format('d M Y H:i') }}.
                @endif
            </p>
        @endif
    </section>
</x-layouts.admin>
