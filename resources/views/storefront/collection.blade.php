<x-layouts.storefront :title="$collection['name']">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <h1 class="text-2xl font-medium sm:text-3xl">{{ $collection['name'] }}</h1>
        <p class="mt-2 max-w-2xl text-muted">{{ $collection['description'] }}</p>
        <x-product-grid class="mt-10" :products="$products" empty="No products in this collection yet." />
    </div>
</x-layouts.storefront>
