<x-layouts.storefront :title="$category['name']">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <x-preview-notice class="mb-8" />
        <h1 class="text-3xl font-medium">{{ $category['name'] }}</h1>
        <p class="mt-2 max-w-xl text-muted">{{ $category['description'] }}</p>
        <x-product-grid class="mt-10" :products="$products" empty="No sample items in this category yet." />
    </div>
</x-layouts.storefront>
