<x-layouts.admin title="Homepage">
    @if (session('status'))
        <p class="mb-4 border border-line bg-paper px-4 py-3 text-sm" role="status">{{ session('status') }}</p>
    @endif
    <p class="mb-4 text-sm text-muted">Upload one photo per screen size. The storefront picks desktop (≥1024px), tablet (768–1023px), or mobile (&lt;768px). WebP, JPEG, or PNG. Max 4 MB each. If you skip tablet or mobile, the next available size is used.</p>
    <div class="mb-8 overflow-x-auto border border-line">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                <tr>
                    <th class="px-3 py-2 font-medium">Section</th>
                    <th class="px-3 py-2 font-medium">Desktop upload</th>
                    <th class="px-3 py-2 font-medium">Tablet upload</th>
                    <th class="px-3 py-2 font-medium">Mobile upload</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($imageSpecs as $placement => $spec)
                    <tr class="border-t border-line">
                        <td class="px-3 py-2 font-medium capitalize">{{ $placement }}</td>
                        <td class="px-3 py-2">{{ $spec['desktop']['width'] }} × {{ $spec['desktop']['height'] }} px</td>
                        <td class="px-3 py-2">{{ $spec['tablet']['width'] }} × {{ $spec['tablet']['height'] }} px</td>
                        <td class="px-3 py-2">{{ $spec['mobile']['width'] }} × {{ $spec['mobile']['height'] }} px</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="space-y-8">
        @foreach ($sections as $section)
            @php
                $spec = \App\Support\Storefront\HomepageImageSpec::for($section->placement);
            @endphp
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

                @if ($spec['uses_images'])
                    <p class="mt-6 text-sm text-muted">{{ $spec['composition'] }}</p>
                    <div class="mt-4 grid gap-6 md:grid-cols-3">
                        @foreach (['desktop', 'tablet', 'mobile'] as $variant)
                            @php
                                $field = 'image_'.$variant;
                                $guide = $spec[$variant];
                                $preview = $section->uploadedImageUrl($variant);
                            @endphp
                            <label class="block text-sm">
                                <span class="mb-1.5 block font-medium">{{ ucfirst($variant) }} image</span>
                                <span class="mb-2 block text-xs text-muted">
                                    {{ $guide['viewport'] }} · export {{ $guide['width'] }} × {{ $guide['height'] }} px (CSS box {{ $guide['css'] }})
                                </span>
                                <input type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/webp" class="text-sm">
                                @if ($preview)
                                    <img src="{{ $preview }}" alt="" class="mt-3 h-24 w-full object-cover">
                                @endif
                            </label>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 text-sm text-muted">{{ $spec['composition'] }}</p>
                @endif

                <label class="mt-4 flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked($section->is_active)>
                    Visible on the homepage
                </label>
                <x-button class="mt-4" type="submit">Save section</x-button>
            </form>
        @endforeach
    </div>
</x-layouts.admin>
