<x-layouts.admin title="Customers">
    <form method="GET" action="{{ route('admin.customers') }}" class="mb-6 flex min-w-0 flex-wrap gap-2">
        <label class="sr-only" for="customer-search">Search customers</label>
        <input id="customer-search" type="search" name="q" value="{{ $search }}" placeholder="Search name or email" class="w-full min-w-0 border border-line bg-paper px-3 py-2 text-sm sm:w-72">
        <x-button type="submit" variant="secondary">Search</x-button>
    </form>

    @if ($customers->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No registered customers match this view. Administrators are not listed here.</p>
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
                            <td class="px-4 py-3 text-right">
                                <a class="underline-offset-4 hover:underline" href="{{ route('admin.customers.show', $customer) }}">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $customers->links() }}</div>
    @endif
</x-layouts.admin>
