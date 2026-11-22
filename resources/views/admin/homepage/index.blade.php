<x-layouts.admin title="Homepage">
    @if (session('status'))
        <p class="mb-4 border border-line bg-paper px-4 py-3 text-sm" role="status">{{ session('status') }}</p>
    @endif
    <p class="mb-6 text-sm text-muted">These titles, descriptions, and images appear on the storefront homepage. Product cards still use preview catalog data.</p>
    <div class="space-y-8">
        @foreach ($sections as $section)
            <form method="post" action="{{ route('admin.homepage.update', $section) }}" enctype="multipart/form-data" class="border border-line bg-paper p-5">
                @csrf
                @method('PUT')
                <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ $section->placement }} · {{ $section->key }}</p>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <x-form-input name="eyebrow" label="Eyebrow" :value="old('eyebrow', $section->eyebrow)" />
                    <x-form-input name="title" label="Title" :value="old('title', $section->title)" />
                    <x-form-input name="link_label" label="Link label" :value="old('link_label', $section->link_label)" />
                    <x-form-input name="link_url" label="Link URL" :value="old('link_url', $section->link_url)" />
                </div>
                <label class="mt-4 block">
                    <span class="mb-1.5 block text-sm font-medium">Description</span>
                    <textarea name="description" rows="3" class="w-full border border-line px-3 py-2 text-sm">{{ old('description', $section->description) }}</textarea>
                </label>
                <label class="mt-4 block text-sm">
                    <span class="mb-1.5 block font-medium">Image</span>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="text-sm">
                    @if ($section->imageUrl())
                        <img src="{{ $section->imageUrl() }}" alt="" class="mt-3 h-24 w-40 object-cover">
                    @endif
                </label>
                <label class="mt-4 flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked($section->is_active)>
                    Visible on the homepage
                </label>
                <x-button class="mt-4" type="submit">Save section</x-button>
            </form>
        @endforeach
    </div>
</x-layouts.admin>
