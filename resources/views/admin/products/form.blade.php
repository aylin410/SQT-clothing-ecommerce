<x-layouts.admin :title="$product->exists ? 'Edit product' : 'Add product'">
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="max-w-4xl space-y-8">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif
        <div class="grid gap-4 md:grid-cols-2">
            <x-form-input name="name" label="Product name" :value="old('name', $product->name)" required />
            <x-form-input name="slug" label="Slug" :value="old('slug', $product->slug)" />
            <x-form-input name="base_price" label="Base price" type="number" :value="old('base_price', $product->base_price)" required step="0.01" min="0.01" />
            <label class="block">
                <span class="mb-1.5 block text-sm font-medium text-ink">Category</span>
                <select name="category_id" required class="w-full border border-line bg-paper px-3 py-2.5 text-sm">
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="mb-1.5 block text-sm font-medium text-ink">Gender</span>
                <select name="gender" required class="w-full border border-line bg-paper px-3 py-2.5 text-sm">
                    @foreach ($genders as $gender)
                        <option value="{{ $gender->value }}" @selected(old('gender', $product->gender?->value) === $gender->value)>{{ $gender->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="mb-1.5 block text-sm font-medium text-ink">Season</span>
                <select name="season" class="w-full border border-line bg-paper px-3 py-2.5 text-sm">
                    <option value="">Year-round</option>
                    @foreach ($seasons as $season)
                        <option value="{{ $season->value }}" @selected(old('season', $product->season?->value) === $season->value)>{{ str_replace('_', '/', $season->value) }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <label class="block">
            <span class="mb-1.5 block text-sm font-medium">Description</span>
            <textarea name="description" required class="w-full border border-line bg-paper px-3 py-2.5 text-sm" rows="4">{{ old('description', $product->description) }}</textarea>
        </label>
        <fieldset>
            <legend class="text-sm font-medium">Product images</legend>
            <p class="mt-1 text-xs text-muted">JPEG, PNG, or WebP. Max 4 MB each. Stored on the local public disk.</p>
            <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="mt-3 block text-sm">
            @if ($product->images?->isNotEmpty())
                <ul class="mt-4 grid gap-4 sm:grid-cols-3">
                    @foreach ($product->images as $image)
                        <li class="border border-line bg-paper p-3 text-sm">
                            <img src="{{ $image->url() }}" alt="{{ $image->alt_text }}" class="mb-2 h-32 w-full object-cover">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="primary_image_id" value="{{ $image->id }}" @checked($image->is_primary)>
                                Primary
                            </label>
                            <label class="mt-2 flex items-center gap-2 text-red-800">
                                <input type="checkbox" name="remove_image_ids[]" value="{{ $image->id }}">
                                Remove
                            </label>
                        </li>
                    @endforeach
                </ul>
            @endif
        </fieldset>
        <fieldset>
            <legend class="text-sm font-medium">Size and color variants</legend>
            <p class="mt-1 text-xs text-muted">Each row is one SKU. Stock cannot be negative. Optional price override replaces the base price for that combination.</p>
            <div class="mt-3 overflow-x-auto border border-line">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                        <tr>
                            <th class="px-3 py-2">Color</th>
                            <th class="px-3 py-2">Size</th>
                            <th class="px-3 py-2">SKU</th>
                            <th class="px-3 py-2">Stock</th>
                            <th class="px-3 py-2">Price override</th>
                            <th class="px-3 py-2">Active</th>
                            <th class="px-3 py-2">Remove</th>
                        </tr>
                    </thead>
                    <tbody id="variant-rows">
                        @php
                            $oldVariants = old('variants');
                            $rows = $oldVariants ?: ($product->variants?->values()->all() ?: [null]);
                        @endphp
                        @foreach ($rows as $index => $variant)
                            @php
                                $isArray = is_array($variant);
                                $vid = $isArray ? ($variant['id'] ?? '') : ($variant->id ?? '');
                                $sizeId = $isArray ? ($variant['size_id'] ?? '') : ($variant->size_id ?? '');
                                $colorId = $isArray ? ($variant['color_id'] ?? '') : ($variant->color_id ?? '');
                                $sku = $isArray ? ($variant['sku'] ?? '') : ($variant->sku ?? '');
                                $stock = $isArray ? ($variant['stock_quantity'] ?? 0) : ($variant->stock_quantity ?? 0);
                                $override = $isArray ? ($variant['price_override'] ?? '') : ($variant->price_override ?? '');
                                $active = $isArray ? ! empty($variant['is_active']) : ($variant->is_active ?? true);
                            @endphp
                            <tr class="border-t border-line variant-row">
                                <td class="px-3 py-2">
                                    @if ($vid)
                                        <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $vid }}">
                                    @endif
                                    <select name="variants[{{ $index }}][color_id]" required class="w-full border border-line px-2 py-1">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}" @selected((string) $colorId === (string) $color->id)>{{ $color->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-3 py-2">
                                    <select name="variants[{{ $index }}][size_id]" required class="w-full border border-line px-2 py-1">
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}" @selected((string) $sizeId === (string) $size->id)>{{ $size->name }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-3 py-2"><input name="variants[{{ $index }}][sku]" value="{{ $sku }}" class="w-32 border border-line px-2 py-1" placeholder="Auto"></td>
                                <td class="px-3 py-2"><input type="number" min="0" required name="variants[{{ $index }}][stock_quantity]" value="{{ $stock }}" class="w-20 border border-line px-2 py-1"></td>
                                <td class="px-3 py-2"><input type="number" min="0" step="0.01" name="variants[{{ $index }}][price_override]" value="{{ $override }}" class="w-24 border border-line px-2 py-1"></td>
                                <td class="px-3 py-2"><input type="checkbox" name="variants[{{ $index }}][is_active]" value="1" @checked($active)></td>
                                <td class="px-3 py-2"><input type="checkbox" name="variants[{{ $index }}][_delete]" value="1"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="button" id="add-variant" class="mt-3 text-sm underline-offset-4 hover:underline">Add size/color row</button>
        </fieldset>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))>
            Active (visible after Phase 1D storefront catalog)
        </label>
        <div class="flex flex-wrap gap-3">
            <x-button type="submit">{{ $product->exists ? 'Update product' : 'Save product' }}</x-button>
            <x-button href="{{ route('admin.products.index') }}" variant="ghost">Cancel</x-button>
        </div>
    </form>
    @if ($product->exists)
        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-10 max-w-xl border border-line bg-paper p-5" onsubmit="return confirm('Delete this product, its images, and variants?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm text-red-800 underline-offset-4 hover:underline">Delete product</button>
        </form>
    @endif
    <template id="variant-template">
        <tr class="border-t border-line variant-row">
            <td class="px-3 py-2">
                <select data-name="color_id" required class="w-full border border-line px-2 py-1">
                    @foreach ($colors as $color)
                        <option value="{{ $color->id }}">{{ $color->name }}</option>
                    @endforeach
                </select>
            </td>
            <td class="px-3 py-2">
                <select data-name="size_id" required class="w-full border border-line px-2 py-1">
                    @foreach ($sizes as $size)
                        <option value="{{ $size->id }}">{{ $size->name }}</option>
                    @endforeach
                </select>
            </td>
            <td class="px-3 py-2"><input data-name="sku" class="w-32 border border-line px-2 py-1" placeholder="Auto"></td>
            <td class="px-3 py-2"><input type="number" min="0" required data-name="stock_quantity" value="0" class="w-20 border border-line px-2 py-1"></td>
            <td class="px-3 py-2"><input type="number" min="0" step="0.01" data-name="price_override" class="w-24 border border-line px-2 py-1"></td>
            <td class="px-3 py-2"><input type="checkbox" data-name="is_active" value="1" checked></td>
            <td class="px-3 py-2"><input type="checkbox" data-name="_delete" value="1"></td>
        </tr>
    </template>
    <script>
        document.getElementById('add-variant')?.addEventListener('click', () => {
            const body = document.getElementById('variant-rows');
            const template = document.getElementById('variant-template');
            const index = body.querySelectorAll('tr').length;
            const row = template.content.cloneNode(true);
            row.querySelectorAll('[data-name]').forEach((el) => {
                el.setAttribute('name', `variants[${index}][${el.getAttribute('data-name')}]`);
            });
            body.appendChild(row);
        });
    </script>
</x-layouts.admin>
