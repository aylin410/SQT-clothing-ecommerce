<x-layouts.admin title="Inventory">
    <p class="mb-6 text-sm text-muted">Stock is stored per size and color. Updating here does not create orders or deduct sales.</p>
    @if ($products->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No products with variants yet.</p>
    @else
        <form method="POST" action="{{ route('admin.inventory.update') }}" class="space-y-6">
            @csrf
            @method('PUT')
            @foreach ($products as $product)
                <section class="border border-line bg-paper p-5">
                    <h2 class="font-medium">{{ $product->name }}</h2>
                    <p class="text-xs uppercase tracking-[0.12em] text-muted">{{ $product->category?->name }}</p>
                    @if ($product->variants->isEmpty())
                        <p class="mt-2 text-sm text-muted">No variants.</p>
                    @else
                        <div class="mt-3 overflow-x-auto">
                            <table class="min-w-full text-left text-sm">
                                <thead class="text-xs uppercase tracking-[0.12em] text-muted">
                                    <tr>
                                        <th class="py-2 pr-3">Color</th>
                                        <th class="py-2 pr-3">Size</th>
                                        <th class="py-2 pr-3">SKU</th>
                                        <th class="py-2 pr-3">Availability</th>
                                        <th class="py-2">Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($product->variants as $variant)
                                        <tr class="border-t border-line">
                                            <td class="py-2 pr-3">{{ $variant->color?->name }}</td>
                                            <td class="py-2 pr-3">{{ $variant->size?->name }}</td>
                                            <td class="py-2 pr-3 text-muted">{{ $variant->sku }}</td>
                                            <td class="py-2 pr-3">
                                                @if ($variant->isInStock())
                                                    <span>In stock</span>
                                                @else
                                                    <span class="text-red-800">Out of stock</span>
                                                @endif
                                            </td>
                                            <td class="py-2">
                                                <label>
                                                    <span class="sr-only">Stock for {{ $variant->sku }}</span>
                                                    <input type="number" min="0" required name="stock[{{ $variant->id }}]" value="{{ old('stock.'.$variant->id, $variant->stock_quantity) }}" class="w-24 border border-line px-2 py-1">
                                                </label>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @endforeach
            <x-button type="submit">Save stock</x-button>
        </form>
    @endif
</x-layouts.admin>
