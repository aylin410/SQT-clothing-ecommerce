<x-layouts.admin title="Overview">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Products</p>
            <p class="mt-2 text-3xl font-medium">{{ $productCount }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Categories</p>
            <p class="mt-2 text-3xl font-medium">{{ $categoryCount }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Variants</p>
            <p class="mt-2 text-3xl font-medium">{{ $variantCount }}</p>
        </div>
        <div class="border border-line bg-paper p-5">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">Low stock (&lt; 5)</p>
            <p class="mt-2 text-3xl font-medium">{{ $lowStock }}</p>
        </div>
    </div>
    <p class="mt-8 text-sm text-muted">Orders, customers, and reports remain Coming Soon. Catalog, inventory, and homepage editing are live against MySQL.</p>
</x-layouts.admin>
