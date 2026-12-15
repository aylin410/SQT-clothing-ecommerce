<x-layouts.admin title="Products">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex min-w-0 flex-1 flex-wrap gap-2">
            <label class="sr-only" for="product-search">Search products</label>
            <input id="product-search" type="search" name="q" value="{{ $search }}" placeholder="Search name or slug" class="w-full min-w-0 border border-line bg-paper px-3 py-2 text-sm sm:w-64">
            <x-button type="submit" variant="secondary">Search</x-button>
        </form>
        <x-button href="{{ route('admin.products.create') }}" variant="secondary">Add product</x-button>
    </div>
    @if ($products->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No products match this view. Add a product with at least one size/color variant.</p>
    @else
        <div class="overflow-x-auto border border-line bg-paper">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">Category</th>
                        <th class="px-4 py-3 font-medium">Price</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="border-b border-line last:border-0">
                            <td class="px-4 py-3">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-muted">{{ $product->category?->name }}</td>
                            <td class="px-4 py-3">${{ number_format((float) $product->base_price, 2) }}</td>
                            <td class="px-4 py-3">{{ $product->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a class="underline-offset-4 hover:underline" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    @endif
</x-layouts.admin>
