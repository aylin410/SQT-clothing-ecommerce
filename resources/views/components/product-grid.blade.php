@props([
    'products',
    'empty' => 'No products match this view yet.',
])

<div {{ $attributes->class('grid gap-8 sm:grid-cols-2 lg:grid-cols-3') }}>
    @forelse ($products as $product)
        <x-product-card :product="$product" />
    @empty
        <div class="col-span-full border border-dashed border-line px-6 py-16 text-center">
            <p class="text-sm text-muted">{{ $empty }}</p>
        </div>
    @endforelse
</div>
