<x-layouts.admin title="Orders">
    <form method="GET" action="{{ route('admin.orders') }}" class="mb-6 flex flex-col gap-3 md:flex-row md:flex-wrap md:items-end">
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="order-search">Search</label>
            <input id="order-search" type="search" name="q" value="{{ $search }}" placeholder="Reference, name, or email" class="w-full border border-line bg-paper px-3 py-2 text-sm md:w-72">
        </div>
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="order-status">Order status</label>
            <select id="order-status" name="status" class="w-full border border-line bg-paper px-3 py-2 text-sm md:w-auto">
                <option value="">All</option>
                @foreach ($orderStatuses as $status)
                    <option value="{{ $status->value }}" @selected($statusFilter === $status->value)>{{ $status->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="order-payment">Payment</label>
            <select id="order-payment" name="payment" class="w-full border border-line bg-paper px-3 py-2 text-sm md:w-auto">
                <option value="">All</option>
                @foreach ($paymentStatuses as $status)
                    <option value="{{ $status->value }}" @selected($paymentFilter === $status->value)>{{ $status->name }}</option>
                @endforeach
            </select>
        </div>
        <x-button type="submit" variant="secondary">Filter</x-button>
    </form>

    @if ($orders->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No orders match this view.</p>
    @else
        <div class="overflow-x-auto border border-line bg-paper">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Reference</th>
                        <th class="px-4 py-3 font-medium">Customer</th>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Total</th>
                        <th class="px-4 py-3 font-medium">Payment</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr class="border-b border-line last:border-0">
                            <td class="px-4 py-3 font-medium">{{ $order->reference }}</td>
                            <td class="px-4 py-3">
                                <p>{{ $order->customer_name }}</p>
                                <p class="text-xs text-muted">{{ $order->customer_email }} · {{ $order->isGuestOrder() ? 'Guest' : 'Account' }}</p>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">${{ number_format((float) $order->total, 2) }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$order->payment_status" /></td>
                            <td class="px-4 py-3"><x-status-badge :status="$order->status" /></td>
                            <td class="px-4 py-3 text-right">
                                <a class="underline-offset-4 hover:underline" href="{{ route('admin.orders.show', $order) }}">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    @endif
</x-layouts.admin>
