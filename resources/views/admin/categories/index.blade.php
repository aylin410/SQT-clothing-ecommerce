<x-layouts.admin title="Categories">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-muted">Hierarchy is stored with parent_id. Active categories appear in the Women, Men, and Products menus.</p>
        <x-button href="{{ route('admin.categories.create') }}" variant="secondary">Add category</x-button>
    </div>
    @if ($categories->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No categories yet. Create a main category, then add subcategories under it.</p>
    @else
        <div class="overflow-x-auto border border-line bg-paper">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Level</th>
                        <th class="px-4 py-3">Sort</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Products</th>
                        <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        @php $depth = (int) $category->getAttribute('depth'); @endphp
                        <tr class="border-b border-line last:border-0">
                            <td class="px-4 py-3" style="padding-left: {{ 16 + ($depth * 20) }}px">
                                <span @class(['font-semibold' => $depth === 0, 'text-ink' => $depth === 0, 'text-muted' => $depth > 0])>
                                    @if ($depth > 0)
                                        <span aria-hidden="true">↳ </span>
                                    @endif
                                    {{ $category->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted">{{ $category->slug }}</td>
                            <td class="px-4 py-3 text-muted">{{ $depth === 0 ? 'Main' : 'Subcategory' }}</td>
                            <td class="px-4 py-3">{{ $category->sort_order }}</td>
                            <td class="px-4 py-3">{{ $category->is_active ? 'Active' : 'Inactive' }}</td>
                            <td class="px-4 py-3">{{ $category->products_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <a class="underline-offset-4 hover:underline" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                <a class="ml-3 underline-offset-4 hover:underline" href="{{ route('admin.categories.create', ['parent_id' => $category->id]) }}">Add child</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.admin>
