@props(['product'])

@php
    $wished = in_array((int) ($product['id'] ?? 0), $wishlistProductIds ?? [], true);
@endphp

<article class="group">
    <div class="relative">
        <a href="{{ route('products.show', $product['slug']) }}" class="block">
            <div class="relative aspect-[3/4] overflow-hidden border border-line bg-canvas">
                @if (! empty($product['image_url']))
                    <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}" class="h-full w-full object-cover transition-opacity duration-200 group-hover:opacity-90">
                @else
                    <div class="h-full w-full transition-opacity duration-200 group-hover:opacity-90" style="background-color: {{ $product['swatch'] ?? '#e7e5e4' }}"></div>
                @endif
            </div>
        </a>
        @if (! empty($product['id']))
            <div class="absolute right-2 top-2 z-10">
                <x-wishlist-toggle :product-id="$product['id']" :product-slug="$product['slug']" :wished="$wished" class="border border-line bg-paper/90 p-2" />
            </div>
        @endif
    </div>
    <a href="{{ route('products.show', $product['slug']) }}" class="mt-3 block space-y-1">
        <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ $product['category_name'] }}</p>
        <h3 class="text-base font-medium text-ink">{{ $product['name'] }}</h3>
        <p class="text-sm text-muted">${{ number_format((float) $product['price'], 2) }}</p>
    </a>
</article>
