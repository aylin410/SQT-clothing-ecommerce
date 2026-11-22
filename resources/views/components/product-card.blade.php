@props(['product'])

<article class="group">
    <a href="{{ route('products.show', $product['slug']) }}" class="block">
        <div class="relative aspect-[3/4] overflow-hidden border border-line bg-canvas">
            <div class="h-full w-full transition-opacity duration-200 group-hover:opacity-90" style="background-color: {{ $product['swatch'] }}"></div>
            <span class="absolute left-3 top-3 bg-paper/90 px-2 py-1 text-[10px] uppercase tracking-[0.16em] text-muted">Preview</span>
        </div>
        <div class="mt-3 space-y-1">
            <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ $product['category_name'] }}</p>
            <h3 class="text-base font-medium text-ink">{{ $product['name'] }}</h3>
            <p class="text-sm text-muted">${{ number_format($product['price'], 2) }}</p>
        </div>
    </a>
</article>
