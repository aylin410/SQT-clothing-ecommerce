<x-layouts.storefront :title="$category['name']">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <h1 class="text-2xl font-medium sm:text-3xl">{{ $category['name'] }}</h1>
        <p class="mt-2 max-w-xl text-muted">{{ $category['description'] }}</p>
        @if ($gender)
            <p class="mt-2 text-xs uppercase tracking-[0.14em] text-muted">{{ ucfirst($gender) }}</p>
        @endif
        <x-product-grid class="mt-10" :products="$products" empty="No products in this category yet." />
    </div>
</x-layouts.storefront>
