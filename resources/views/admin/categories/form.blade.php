<x-layouts.admin :title="$category->exists ? 'Edit category' : 'Add category'">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="max-w-xl space-y-5">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <x-form-input name="name" label="Name" :value="old('name', $category->name)" required />
        <x-form-input name="slug" label="Slug" :value="old('slug', $category->slug)" />
        <p class="text-xs text-muted">Leave slug blank to generate it from the name.</p>
        <label class="block">
            <span class="mb-1.5 block text-sm font-medium text-ink">Description</span>
            <textarea name="description" rows="4" class="w-full border border-line bg-paper px-3 py-2.5 text-sm">{{ old('description', $category->description) }}</textarea>
        </label>
        <label class="block">
            <span class="mb-1.5 block text-sm font-medium text-ink">Parent category</span>
            <select name="parent_id" class="w-full border border-line bg-paper px-3 py-2.5 text-sm">
                <option value="">None (main category)</option>
                @foreach ($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id) === (string) $parent->id)>
                        {{ str_repeat('— ', (int) $parent->getAttribute('depth')) }}{{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </label>
        <x-form-input name="sort_order" label="Sort order" type="number" :value="old('sort_order', $category->sort_order ?? 0)" required />
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))>
            Active (shown in the Products menu)
        </label>
        <div class="flex flex-wrap gap-3">
            <x-button type="submit">{{ $category->exists ? 'Save category' : 'Create category' }}</x-button>
            <x-button href="{{ route('admin.categories.index') }}" variant="ghost">Cancel</x-button>
        </div>
    </form>
    @if ($category->exists)
        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="mt-10 max-w-xl border border-line bg-paper p-5" onsubmit="return confirm('Delete this category? Categories with products or children cannot be deleted.');">
            @csrf
            @method('DELETE')
            <p class="text-sm text-muted">Safe delete: blocked when products or child categories exist. Deactivate instead.</p>
            <button type="submit" class="mt-3 text-sm text-red-800 underline-offset-4 hover:underline">Delete category</button>
        </form>
    @endif
</x-layouts.admin>
