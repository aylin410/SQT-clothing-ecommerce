<x-layouts.admin title="Products">
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-muted">Sample rows for table layout. Editing opens a preview form.</p>
        <x-button href="{{ route('admin.products.create') }}" variant="secondary">Add product preview</x-button>
    </div>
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
                        <td class="px-4 py-3">{{ $product['name'] }}</td>
                        <td class="px-4 py-3 text-muted">{{ $product['category_name'] }}</td>
                        <td class="px-4 py-3">${{ number_format($product['price'], 2) }}</td>
                        <td class="px-4 py-3">Preview</td>
                        <td class="px-4 py-3 text-right">
                            <a class="underline-offset-4 hover:underline" href="{{ route('admin.products.edit', $product['slug']) }}">Edit layout</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.admin>
