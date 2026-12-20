<x-layouts.admin :title="$customer->name">
    <p class="text-sm">
        <a href="{{ route('admin.customers') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to users</a>
    </p>

    <section class="mt-6 border border-line bg-paper p-5 text-sm">
        <h2 class="text-lg font-medium">Account</h2>
        <p class="mt-4 font-medium">{{ $customer->name }}</p>
        <p class="mt-1 text-muted">{{ $customer->email }}</p>
        <p class="mt-1 text-muted">Registered {{ $customer->created_at->format('d M Y') }}</p>
        <p class="mt-4">{{ $orderCount }} {{ \Illuminate\Support\Str::plural('order', $orderCount) }} · ${{ number_format((float) $spent, 2) }} spent on successful, non-cancelled orders</p>
    </section>

    <section class="mt-8">
        <h2 class="text-lg font-medium">Saved addresses</h2>
        @if ($customer->addresses->isEmpty())
            <p class="mt-4 border border-dashed border-line bg-paper px-4 py-8 text-center text-sm text-muted">This user has not saved a delivery address.</p>
        @else
            <ul class="mt-4 grid gap-4 md:grid-cols-2">
                @foreach ($customer->addresses as $address)
                    <li class="border border-line bg-paper p-4 text-sm">
                        @if ($address->is_default)
                            <p class="text-xs uppercase tracking-[0.12em] text-muted">Default</p>
                        @endif
                        <p class="font-medium">{{ $address->recipient_name }}</p>
                        <p class="mt-1 text-muted">{{ $address->phone }}</p>
                        <p class="mt-1 text-muted">{{ $address->address_line }}</p>
                        <p class="text-muted">{{ $address->city }} {{ $address->postal_code }}</p>
                        <p class="text-muted">{{ $address->country }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="mt-8">
        <h2 class="text-lg font-medium">Order history</h2>
        @if ($orders->isEmpty())
            <p class="mt-4 border border-dashed border-line bg-paper px-4 py-8 text-center text-sm text-muted">No orders are linked to this account. Guest checkouts with the same email are not attached automatically.</p>
        @else
            <ul class="mt-4 divide-y divide-line border border-line bg-paper">
                @foreach ($orders as $order)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-sm">
                        <div>
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-medium underline-offset-4 hover:underline">{{ $order->reference }}</a>
                            <p class="text-muted">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$order->status" />
                            <span>${{ number_format((float) $order->total, 2) }}</span>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4">{{ $orders->links() }}</div>
        @endif
    </section>
</x-layouts.admin>
