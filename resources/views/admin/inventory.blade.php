<x-layouts.admin title="Inventory">
    <p class="mb-6 text-sm text-muted">Variant stock preview from sample data. No stock updates are performed.</p>
    <div class="space-y-6">
        @foreach ($products as $product)
            <section class="border border-line bg-paper p-5">
                <h2 class="font-medium">{{ $product['name'] }}</h2>
                <ul class="mt-3 grid gap-2 text-sm text-muted md:grid-cols-2">
                    @foreach (array_slice($product['variants'], 0, 6) as $variant)
                        <li>{{ $variant['color'] }} / {{ $variant['size'] }} — {{ $variant['stock'] }} (sample)</li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</x-layouts.admin>
