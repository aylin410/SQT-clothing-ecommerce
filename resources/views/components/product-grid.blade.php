@props([
    'products',
    'empty' => 'No sample items match this preview yet.',
])

<div {{ $attributes->class('grid gap-8 sm:grid-cols-2 lg:grid-cols-3') }}>
    @forelse ($products as $product)
        <x-product-card :product="$product" />
    @empty
        <p class="text-sm text-muted">{{ $empty }}</p>
    @endforelse
</div>
