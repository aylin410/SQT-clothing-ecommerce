<x-layouts.storefront title="Wishlist">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <h1 class="text-3xl font-medium">Wishlist</h1>
        <p class="mt-2 text-sm text-muted">Saved pieces stay in this list until you remove them. Sign in to keep them on your account.</p>

        @if ($products->isEmpty())
            <div class="mt-10 border border-dashed border-line px-6 py-16 text-center">
                <p class="text-sm text-muted">Your wishlist is empty.</p>
                <div class="mt-5">
                    <x-button href="{{ route('shop') }}">Continue shopping</x-button>
                </div>
            </div>
        @else
            <ul class="mt-10 divide-y divide-line border-y border-line">
                @foreach ($products as $product)
                    @php
                        $image = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                        $inStock = $product->variants->contains(fn ($variant) => $variant->isInStock() && $variant->is_active);
                    @endphp
                    <li class="flex flex-wrap gap-4 py-6">
                        <a href="{{ route('products.show', $product) }}" class="h-28 w-20 shrink-0 overflow-hidden border border-line bg-canvas">
                            @if ($image)
                                <img src="{{ $image->url() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                            @endif
                        </a>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs uppercase tracking-[0.12em] text-muted">{{ $product->category?->name }}</p>
                            <h2 class="mt-1 text-lg font-medium">{{ $product->name }}</h2>
                            <p class="mt-1 text-sm">${{ number_format((float) $product->base_price, 2) }}</p>
                            <p class="mt-2 text-sm {{ $inStock ? 'text-muted' : 'text-red-800' }}">{{ $inStock ? 'In stock — choose size and color on the product page to add to cart.' : 'Currently out of stock' }}</p>
                            <div class="mt-4 flex flex-wrap gap-3">
                                <x-button href="{{ route('products.show', $product) }}" variant="secondary">View product</x-button>
                                <form method="POST" action="{{ route('wishlist.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 text-sm text-muted underline-offset-4 hover:text-ink hover:underline">Remove</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="mt-8">
                <x-button href="{{ route('shop') }}" variant="secondary">Continue shopping</x-button>
            </div>
        @endif
    </div>
</x-layouts.storefront>
