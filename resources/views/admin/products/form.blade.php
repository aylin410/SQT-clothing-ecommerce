<x-layouts.admin :title="$mode === 'create' ? 'Add product' : 'Edit product'">
    <form class="max-w-3xl space-y-8" onsubmit="return false;">
        <p class="text-sm text-muted">Form fields are disabled. Saving is not implemented — Phase 1B will persist to MySQL.</p>
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input name="name" label="Product name" :value="$product['name'] ?? ''" disabled />
            <x-form-input name="price" label="Price" type="number" :value="$product['price'] ?? ''" disabled />
        </div>
        <label class="block">
            <span class="mb-1.5 block text-sm font-medium">Description</span>
            <textarea disabled class="w-full border border-line bg-canvas px-3 py-2.5 text-sm text-muted" rows="4">{{ $product['description'] ?? '' }}</textarea>
        </label>
        <label class="block max-w-sm">
            <span class="mb-1.5 block text-sm font-medium">Category</span>
            <select disabled class="w-full border border-line bg-canvas px-3 py-2.5 text-sm text-muted">
                @foreach ($categories as $category)
                    <option @selected(($product['category_slug'] ?? '') === $category['slug'])>{{ $category['name'] }}</option>
                @endforeach
            </select>
        </label>
        <fieldset>
            <legend class="text-sm font-medium">Product images</legend>
            <p class="mt-1 text-xs text-muted">Local filesystem uploads will be added in Phase 1B.</p>
            <input disabled type="file" class="mt-3 block text-sm text-muted" accept="image/*">
        </fieldset>
        <fieldset>
            <legend class="text-sm font-medium">Sizes</legend>
            <div class="mt-3 flex flex-wrap gap-3">
                @foreach ($sizes as $size)
                    <label class="flex items-center gap-2 text-sm text-muted">
                        <input type="checkbox" disabled @checked(in_array($size, $product['sizes'] ?? ['S', 'M', 'L'], true))>
                        {{ $size }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <fieldset>
            <legend class="text-sm font-medium">Colors</legend>
            <div class="mt-3 flex flex-wrap gap-3">
                @foreach ($colors as $color)
                    <label class="flex items-center gap-2 text-sm text-muted">
                        <input type="checkbox" disabled @checked(in_array($color, $product['colors'] ?? ['Black', 'White'], true))>
                        {{ $color }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <fieldset>
            <legend class="text-sm font-medium">Stock per variant</legend>
            <p class="mt-1 text-xs text-muted">Each size/color pair will become a <code>product_variants</code> row later.</p>
            <div class="mt-3 overflow-x-auto border border-line">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                        <tr>
                            <th class="px-3 py-2">Color</th>
                            <th class="px-3 py-2">Size</th>
                            <th class="px-3 py-2">Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($product['variants'] ?? [['color' => 'Black', 'size' => 'M', 'stock' => 0]] as $variant)
                            <tr class="border-t border-line">
                                <td class="px-3 py-2">{{ $variant['color'] }}</td>
                                <td class="px-3 py-2">{{ $variant['size'] }}</td>
                                <td class="px-3 py-2">
                                    <input disabled type="number" value="{{ $variant['stock'] }}" class="w-24 border border-line bg-canvas px-2 py-1">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </fieldset>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" disabled checked>
            Active (visible on storefront)
        </label>
        <x-button variant="coming-soon" disabled>{{ $mode === 'create' ? 'Save product — Coming Soon' : 'Update product — Coming Soon' }}</x-button>
    </form>
</x-layouts.admin>
