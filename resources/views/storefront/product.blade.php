<x-layouts.storefront :title="$product->name">
    <div class="mx-auto max-w-6xl px-4 pt-10 pb-28 md:px-6 md:pb-10">
        <div class="grid gap-12 lg:grid-cols-2">
            <div>
                @php
                    $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
                @endphp
                @if ($primary)
                    <img data-gallery-frame src="{{ $primary->url() }}" alt="{{ $product->name }}" class="aspect-[4/5] w-full border border-line object-cover sm:aspect-[3/4]">
                    <div class="mt-3 flex gap-2 overflow-x-auto pb-1">
                        @foreach ($product->images as $image)
                            <button type="button" data-gallery-image="{{ $image->url() }}" class="h-16 w-16 shrink-0 overflow-hidden border border-line">
                                <img src="{{ $image->url() }}" alt="{{ $image->alt_text }}" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="aspect-[3/4] border border-line bg-canvas" aria-hidden="true"></div>
                @endif
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.16em] text-muted">{{ $product->category?->name }}</p>
                <h1 class="mt-2 text-2xl font-medium sm:text-3xl">{{ $product->name }}</h1>
                <p class="mt-3 text-lg">${{ number_format($selectedVariant?->effectivePrice() ?? (float) $product->base_price, 2) }}</p>
                <p class="mt-4 max-w-md text-sm leading-6 text-muted">{{ $product->description }}</p>

                <form method="get" action="{{ route('products.show', $product->slug) }}" class="mt-8 space-y-6">
                    <fieldset>
                        <legend class="text-sm font-medium">Color</legend>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($colors as $color)
                                <label class="cursor-pointer border px-3 py-2 text-sm {{ $selectedColor === $color->name ? 'border-ink' : 'border-line' }}">
                                    <input class="sr-only" type="radio" name="color" value="{{ $color->name }}" @checked($selectedColor === $color->name) onchange="this.form.submit()">
                                    {{ $color->name }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend class="text-sm font-medium">Size</legend>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @forelse ($sizesForColor as $variant)
                                @php $available = $variant->isInStock(); @endphp
                                <label @class([
                                    'border px-3 py-2 text-sm',
                                    'cursor-pointer' => $available,
                                    'cursor-not-allowed opacity-40' => ! $available,
                                    'border-ink' => $selectedSize === $variant->size->name && $available,
                                    'border-line' => $selectedSize !== $variant->size->name || ! $available,
                                ])>
                                    <input class="sr-only" type="radio" name="size" value="{{ $variant->size->name }}" @checked($selectedSize === $variant->size->name) @disabled(! $available) onchange="this.form.submit()">
                                    {{ $variant->size->name }}
                                </label>
                            @empty
                                <p class="text-sm text-muted">No sizes for this color.</p>
                            @endforelse
                        </div>
                    </fieldset>
                </form>

                @php
                    $onWishlist = in_array($product->id, $wishlistProductIds ?? [], true);
                @endphp
                @if ($selectedVariant === null)
                    <p class="mt-6 text-sm text-muted">This combination is not available.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-wishlist-toggle :product-id="$product->id" :product-slug="$product->slug" :wished="$onWishlist" class="border border-line px-5 py-2.5 text-sm">
                            <span class="ml-2">{{ $onWishlist ? 'Saved to wishlist' : 'Save to wishlist' }}</span>
                        </x-wishlist-toggle>
                    </div>
                @elseif (! $selectedVariant->isInStock())
                    <p class="mt-6 text-sm font-medium text-red-800" role="status">Out of Stock</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-wishlist-toggle :product-id="$product->id" :product-slug="$product->slug" :wished="$onWishlist" class="border border-line px-5 py-2.5 text-sm">
                            <span class="ml-2">{{ $onWishlist ? 'Saved to wishlist' : 'Save to wishlist' }}</span>
                        </x-wishlist-toggle>
                    </div>
                @else
                    <p class="mt-6 text-sm text-muted" role="status">{{ $selectedVariant->stock_quantity }} in stock · {{ $selectedVariant->sku }}</p>
                    <form id="add-to-cart" method="POST" action="{{ route('cart.items.store') }}" class="mt-8 space-y-4">
                        @csrf
                        <input type="hidden" name="product_variant_id" value="{{ $selectedVariant->id }}">
                        <label class="block text-sm font-medium">
                            Quantity
                            <input
                                type="number"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="{{ $selectedVariant->stock_quantity }}"
                                class="mt-2 block w-24 border border-line bg-paper px-3 py-2 text-sm"
                            >
                        </label>
                        @error('product_variant_id')
                            <p class="text-sm text-red-800" role="alert">{{ $message }}</p>
                        @enderror
                        @error('quantity')
                            <p class="text-sm text-red-800" role="alert">{{ $message }}</p>
                        @enderror
                    </form>
                    <div class="fixed inset-x-0 bottom-0 z-20 flex flex-col gap-2 border-t border-line bg-paper px-4 pt-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] sm:static sm:mt-4 sm:flex-row sm:flex-wrap sm:border-0 sm:bg-transparent sm:p-0">
                        <x-button type="submit" form="add-to-cart" class="w-full sm:w-auto">Add to cart</x-button>
                        <x-wishlist-toggle :product-id="$product->id" :product-slug="$product->slug" :wished="$onWishlist" class="w-full border border-line px-5 py-2.5 text-sm sm:w-auto">
                            <span class="ml-2">{{ $onWishlist ? 'Saved to wishlist' : 'Save to wishlist' }}</span>
                        </x-wishlist-toggle>
                    </div>
                @endif
            </div>
        </div>
        <section class="mt-16">
            <h2 class="text-xl font-medium">More from this category</h2>
            <x-product-grid class="mt-6 lg:grid-cols-4" :products="$related" empty="No other products in this category yet." />
        </section>
    </div>
</x-layouts.storefront>
