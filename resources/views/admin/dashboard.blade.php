<x-layouts.admin title="Overview">
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Sample products</p>
            <p class="mt-2 text-3xl font-medium">{{ $productCount }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Sample categories</p>
            <p class="mt-2 text-3xl font-medium">{{ $categoryCount }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Orders</p>
            <p class="mt-2 text-3xl font-medium">—</p>
            <p class="mt-1 text-xs text-muted">Coming Soon</p>
        </div>
    </div>
    <p class="mt-8 text-sm text-muted">Use Products and Add product to review catalog form layout. Counts above are from <code>CatalogPreview</code>, not MySQL.</p>
</x-layouts.admin>
