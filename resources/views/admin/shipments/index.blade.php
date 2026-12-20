<x-layouts.admin title="Shipping & Delivery">
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($statuses as $status)
            <a href="{{ route('admin.shipments.index', array_filter(['status' => $status->value, 'q' => $search !== '' ? $search : null])) }}" class="border border-line bg-paper p-5 hover:bg-canvas">
                <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ $status->label() }}</p>
                <p class="mt-2 text-3xl font-medium">{{ $counts[$status->value] ?? 0 }}</p>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.shipments.index') }}" class="mb-6 flex flex-col gap-3 md:flex-row md:flex-wrap md:items-end">
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="shipment-search">Search</label>
            <input id="shipment-search" type="search" name="q" value="{{ $search }}" placeholder="Reference, name, city, or tracking" class="w-full border border-line bg-paper px-3 py-2 text-sm md:w-72">
        </div>
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="shipment-status">Status</label>
            <select id="shipment-status" name="status" class="w-full border border-line bg-paper px-3 py-2 text-sm md:w-auto">
                <option value="">All eligible</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($statusFilter === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <x-button type="submit" variant="secondary">Filter</x-button>
    </form>

    @if ($shipments->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No paid, non-cancelled orders match this shipping view.</p>
    @else
        <div class="overflow-x-auto border border-line bg-paper">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Order</th>
                        <th class="px-4 py-3 font-medium">Customer</th>
                        <th class="px-4 py-3 font-medium">City</th>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Total</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Carrier</th>
                        <th class="px-4 py-3 font-medium">Tracking</th>
                        <th class="px-4 py-3 font-medium">ETA</th>
                        <th class="px-4 py-3 font-medium"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shipments as $order)
                        @php
                            $shipmentStatus = $order->shipment_status ?? \App\Enums\ShipmentStatus::AwaitingShipment;
                        @endphp
                        <tr class="border-b border-line last:border-0">
                            <td class="px-4 py-3 font-medium">{{ $order->reference }}</td>
                            <td class="px-4 py-3">
                                <p>{{ $order->customer_name }}</p>
                                <p class="text-xs text-muted">{{ $order->isGuestOrder() ? 'Guest' : 'Account' }}</p>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $order->shipping_city }}</td>
                            <td class="px-4 py-3 text-muted">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3">${{ number_format((float) $order->total, 2) }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$shipmentStatus" /></td>
                            <td class="px-4 py-3 text-muted">{{ $order->shipping_carrier ?: '—' }}</td>
                            <td class="px-4 py-3 text-muted">{{ $order->tracking_number ?: '—' }}</td>
                            <td class="px-4 py-3 text-muted">{{ $order->estimated_delivery_date?->format('d M Y') ?: '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a class="underline-offset-4 hover:underline" href="{{ route('admin.shipments.show', $order) }}">Manage Shipment</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $shipments->links() }}</div>
    @endif
</x-layouts.admin>
