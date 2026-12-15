<x-layouts.account title="My account">
    <h1 class="text-3xl font-medium">Hello, {{ $user->name }}</h1>
    <p class="mt-2 text-sm text-muted">Manage your orders, addresses, and profile for the VELORA storefront.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('account.orders.index') }}" class="border border-line p-5 hover:bg-canvas">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Orders</p>
            <p class="mt-2 text-2xl font-medium">{{ $orderCount }}</p>
            <p class="mt-1 text-sm text-muted">View order history</p>
        </a>
        <a href="{{ route('account.addresses.index') }}" class="border border-line p-5 hover:bg-canvas">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Addresses</p>
            <p class="mt-2 text-2xl font-medium">{{ $addressCount }}</p>
            <p class="mt-1 text-sm text-muted">Delivery addresses</p>
        </a>
        <a href="{{ route('account.profile') }}" class="border border-line p-5 hover:bg-canvas">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Profile</p>
            <p class="mt-2 text-lg font-medium truncate">{{ $user->email }}</p>
            <p class="mt-1 text-sm text-muted">Name, email, password</p>
        </a>
    </div>

    <section class="mt-10">
        <div class="flex items-baseline justify-between gap-4">
            <h2 class="text-lg font-medium">Recent orders</h2>
            <a href="{{ route('account.orders.index') }}" class="text-sm text-muted underline-offset-4 hover:text-ink hover:underline">All orders</a>
        </div>
        @if ($recentOrders->isEmpty())
            <div class="mt-4 border border-dashed border-line px-6 py-12 text-center">
                <p class="text-sm text-muted">You have not placed an order yet.</p>
                <div class="mt-5">
                    <x-button href="{{ route('shop') }}">Start shopping</x-button>
                </div>
            </div>
        @else
            <ul class="mt-4 divide-y divide-line border-y border-line">
                @foreach ($recentOrders as $order)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-4">
                        <div>
                            <p class="font-medium">{{ $order->reference }}</p>
                            <p class="mt-1 text-sm text-muted">{{ $order->created_at->format('d M Y') }} · {{ $order->items->count() }} {{ $order->items->count() === 1 ? 'item' : 'items' }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$order->status" />
                            <a href="{{ route('account.orders.show', $order) }}" class="text-sm underline-offset-4 hover:underline">View</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="mt-10">
        <div class="flex items-baseline justify-between gap-4">
            <h2 class="text-lg font-medium">Default address</h2>
            <a href="{{ route('account.addresses.index') }}" class="text-sm text-muted underline-offset-4 hover:text-ink hover:underline">Manage</a>
        </div>
        @if ($defaultAddress)
            <div class="mt-4 border border-line p-5 text-sm">
                <p class="font-medium">{{ $defaultAddress->recipient_name }}</p>
                <p class="mt-1 text-muted">{{ $defaultAddress->address_line }}</p>
                <p class="text-muted">{{ $defaultAddress->city }} {{ $defaultAddress->postal_code }}</p>
                <p class="text-muted">{{ $defaultAddress->country }}</p>
            </div>
        @else
            <div class="mt-4 border border-dashed border-line px-6 py-10 text-center">
                <p class="text-sm text-muted">No saved delivery address yet.</p>
                <div class="mt-5">
                    <x-button href="{{ route('account.addresses.create') }}" variant="secondary">Add an address</x-button>
                </div>
            </div>
        @endif
    </section>
</x-layouts.account>
