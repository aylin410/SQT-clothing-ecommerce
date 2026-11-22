<x-layouts.storefront :title="$collection['name']">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <x-preview-notice
            class="mb-8"
            message="This collection page filters isolated UI preview items. Final collection rules will use catalog fields after Phase 1B."
        />
        <h1 class="text-3xl font-medium">{{ $collection['name'] }}</h1>
        <p class="mt-2 max-w-2xl text-muted">{{ $collection['description'] }}</p>
        <x-product-grid class="mt-10" :products="$products" />
    </div>
</x-layouts.storefront>
