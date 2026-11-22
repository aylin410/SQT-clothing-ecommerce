<x-layouts.admin title="Categories">
    <div class="overflow-x-auto border border-line bg-paper">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-line bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="border-b border-line last:border-0">
                        <td class="px-4 py-3">{{ $category['name'] }}</td>
                        <td class="px-4 py-3 text-muted">{{ $category['slug'] }}</td>
                        <td class="px-4 py-3 text-muted">{{ $category['description'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-button class="mt-6" variant="coming-soon" disabled>Add category — Coming Soon</x-button>
</x-layouts.admin>
