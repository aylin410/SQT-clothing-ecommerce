<x-layouts.admin title="Users">
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Total Registered Users</p>
            <p class="mt-2 text-3xl font-medium">{{ $summary['total'] }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Registered Today</p>
            <p class="mt-2 text-3xl font-medium">{{ $summary['today'] }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Users With Orders</p>
            <p class="mt-2 text-3xl font-medium">{{ $summary['with_orders'] }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Users Without Orders</p>
            <p class="mt-2 text-3xl font-medium">{{ $summary['without_orders'] }}</p>
        </div>
    </div>

    <div class="mb-6 flex flex-wrap gap-2 text-sm">
        @foreach ([
            'all' => 'All Users',
            'today' => 'Registered Today',
            'with_orders' => 'With Orders',
            'without_orders' => 'Without Orders',
        ] as $key => $label)
            <a href="{{ route('admin.customers', array_filter(['filter' => $key === 'all' ? null : $key, 'q' => $search !== '' ? $search : null])) }}" @class([
                'border px-3 py-2',
                'border-ink bg-ink text-paper' => ($filter === 'all' && $key === 'all') || $filter === $key,
                'border-line bg-paper hover:bg-canvas' => ! (($filter === 'all' && $key === 'all') || $filter === $key),
            ])>{{ $label }}</a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.customers') }}" class="mb-6 flex min-w-0 flex-wrap gap-2">
        @if ($filter !== 'all')
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif
        <label class="sr-only" for="customer-search">Search users</label>
        <input id="customer-search" type="search" name="q" value="{{ $search }}" placeholder="Search name or email" class="w-full min-w-0 border border-line bg-paper px-3 py-2 text-sm sm:w-72">
        <x-button type="submit" variant="secondary">Search</x-button>
    </form>

    @if ($customers->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No registered users match this view. Administrators are not listed here.</p>
    @else
        <div class="overflow-x-auto border border-line bg-paper">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Registered</th>
                        <th class="px-4 py-3 font-medium">Orders</th>
                        <th class="px-4 py-3 font-medium">Spent</th>
                        <th class="px-4 py-3 font-medium">Last order</th>
                        <th class="px-4 py-3 font-medium"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr class="border-b border-line last:border-0">
                            <td class="px-4 py-3">{{ $customer->name }}</td>
                            <td class="px-4 py-3 text-muted">{{ $customer->email }}</td>
                            <td class="px-4 py-3 text-muted">{{ $customer->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $customer->orders_count }}</td>
                            <td class="px-4 py-3">${{ number_format((float) ($customer->spent ?? 0), 2) }}</td>
                            <td class="px-4 py-3 text-muted">{{ $customer->last_order_at ? \Illuminate\Support\Carbon::parse($customer->last_order_at)->format('d M Y') : '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a class="underline-offset-4 hover:underline" href="{{ route('admin.customers.show', $customer) }}">View Details</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $customers->links() }}</div>
    @endif
</x-layouts.admin>
