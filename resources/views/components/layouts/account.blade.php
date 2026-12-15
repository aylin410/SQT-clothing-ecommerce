@props(['title' => 'My account'])

<x-layouts.storefront :title="$title">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <div class="md:grid md:grid-cols-[220px_minmax(0,1fr)] md:gap-10">
            <aside class="border-b border-line pb-6 md:border-b-0 md:border-r md:pr-8 md:pb-0">
                <p class="text-xs uppercase tracking-[0.16em] text-muted">Account</p>
                <nav aria-label="Account" class="mt-4 flex gap-1 overflow-x-auto text-sm whitespace-nowrap md:flex-col md:overflow-visible md:whitespace-normal">
                    @foreach ([
                        'account.dashboard' => 'Overview',
                        'account.orders.index' => 'Orders',
                        'account.addresses.index' => 'Addresses',
                        'account.profile' => 'Profile',
                    ] as $route => $label)
                        <a href="{{ route($route) }}" @class([
                            'px-3 py-2 hover:bg-canvas',
                            'bg-canvas font-medium' => request()->routeIs($route) || ($route === 'account.orders.index' && request()->routeIs('account.orders.show')) || ($route === 'account.addresses.index' && request()->routeIs('account.addresses.*')),
                        ])>{{ $label }}</a>
                    @endforeach
                </nav>
                <form method="POST" action="{{ route('logout') }}" class="mt-6">
                    @csrf
                    <button type="submit" class="px-3 py-2 text-sm text-muted underline-offset-4 hover:text-ink hover:underline">Log out</button>
                </form>
            </aside>
            <div class="pt-8 md:pt-0">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-layouts.storefront>
