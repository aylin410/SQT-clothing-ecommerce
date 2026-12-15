<x-layouts.storefront title="Shop">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-3xl font-medium">Shop</h1>
                <p class="mt-2 text-sm text-muted">{{ count($products) }} products.</p>
            </div>
            <form method="get" action="{{ route('shop') }}" class="flex w-full flex-col gap-3 sm:flex-row sm:flex-wrap md:w-auto">
                <input type="hidden" name="q" value="{{ $query }}">
                <label class="text-sm">
                    <span class="sr-only">Category filter</span>
                    <select name="category" class="w-full border border-line bg-paper px-3 py-2 text-sm sm:w-auto" onchange="this.form.submit()">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category['slug'] }}" @selected($selectedCategory === $category['slug'])>{{ $category['name'] }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm">
                    <span class="sr-only">Sort</span>
                    <select name="sort" class="w-full border border-line bg-paper px-3 py-2 text-sm sm:w-auto" onchange="this.form.submit()">
                        <option value="featured" @selected($sort === 'featured')>Featured</option>
                        <option value="price-asc" @selected($sort === 'price-asc')>Price: low to high</option>
                        <option value="price-desc" @selected($sort === 'price-desc')>Price: high to low</option>
                    </select>
                </label>
            </form>
        </div>
        <x-product-grid class="mt-10" :products="$products" empty="No products match this filter." />
    </div>
</x-layouts.storefront>
