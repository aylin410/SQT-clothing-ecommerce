@props(['product'])

<article class="group">
    <a href="{{ route('products.show', $product['slug']) }}" class="block">
        <div class="relative aspect-[3/4] overflow-hidden border border-line bg-canvas">
            @if (! empty($product['image_url']))
                <img src="{{ $product['image_url'] }}" alt="{{ $product['name'] }}" class="h-full w-full object-cover transition-opacity duration-200 group-hover:opacity-90">
            @else
                <div class="h-full w-full transition-opacity duration-200 group-hover:opacity-90" style="background-color: {{ $product['swatch'] ?? '#e7e5e4' }}"></div>
            @endif
        </div>
        <div class="mt-3 space-y-1">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ $product['category_name'] }}</p>
            <h3 class="text-base font-medium text-ink">{{ $product['name'] }}</h3>
            <p class="text-sm text-muted">${{ number_format((float) $product['price'], 2) }}</p>
        </div>
    </a>
</article>
