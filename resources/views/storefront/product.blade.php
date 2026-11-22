<x-layouts.storefront :title="$product['name']">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <x-preview-notice class="mb-8" message="Size and color controls change the preview selection in the URL. They do not read inventory from the database." />
        <div class="grid gap-12 lg:grid-cols-2">
            <div>
                <div data-gallery-frame class="aspect-[3/4] border border-line" style="background-color: {{ $product['images'][0] }}"></div>
                <div class="mt-3 flex gap-2">
                    @foreach ($product['images'] as $image)
                        <button type="button" data-gallery-swatch="{{ $image }}" class="h-16 w-16 border border-line" style="background-color: {{ $image }}" aria-label="Show preview image {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.16em] text-muted">{{ $product['category_name'] }}</p>
                <h1 class="mt-2 text-3xl font-medium">{{ $product['name'] }}</h1>
                <p class="mt-3 text-lg">${{ number_format($product['price'], 2) }}</p>
                <p class="mt-4 max-w-md text-sm leading-6 text-muted">{{ $product['description'] }}</p>

                <form method="get" action="{{ route('products.show', $product['slug']) }}" class="mt-8 space-y-6">
                    <fieldset>
                        <legend class="text-sm font-medium">Color</legend>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($product['colors'] as $color)
                                <label class="cursor-pointer border px-3 py-2 text-sm {{ $selectedColor === $color ? 'border-ink' : 'border-line' }}">
                                    <input class="sr-only" type="radio" name="color" value="{{ $color }}" @checked($selectedColor === $color) onchange="this.form.submit()">
                                    {{ $color }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend class="text-sm font-medium">Size</legend>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($product['sizes'] as $size)
                                <label class="cursor-pointer border px-3 py-2 text-sm {{ $selectedSize === $size ? 'border-ink' : 'border-line' }}">
                                    <input class="sr-only" type="radio" name="size" value="{{ $size }}" @checked($selectedSize === $size) onchange="this.form.submit()">
                                    {{ $size }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                </form>

                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button variant="coming-soon" disabled>Add to cart — Coming Soon</x-button>
                    <x-button variant="coming-soon" disabled>Save to wishlist — Coming Soon</x-button>
                </div>
                <p class="mt-4 text-xs text-muted">Sample stock display: 8 units per size/color pair (not live inventory).</p>
            </div>
        </div>
        <section class="mt-16">
            <h2 class="text-xl font-medium">More sample pieces</h2>
            <x-product-grid class="mt-6 lg:grid-cols-4" :products="array_slice($related, 0, 4)" />
        </section>
    </div>
</x-layouts.storefront>
