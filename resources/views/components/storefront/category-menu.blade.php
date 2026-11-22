@props([
    'categories',
    'gender' => null,
    'id' => 'category-menu',
])

@php
    $columns = [];
    $current = null;

    foreach ($categories as $category) {
        $depth = (int) ($category['depth'] ?? 0);
        if ($depth === 0) {
            $columns[] = ['root' => $category, 'groups' => []];
            $current = array_key_last($columns);
            continue;
        }
        if ($current === null) {
            continue;
        }
        if ($depth === 1) {
            $columns[$current]['groups'][] = ['heading' => $category, 'children' => []];
            continue;
        }
        $groupIndex = array_key_last($columns[$current]['groups']);
        if ($groupIndex !== null) {
            $columns[$current]['groups'][$groupIndex]['children'][] = $category;
        }
    }

    $link = function (array $category) use ($gender): string {
        return $gender
            ? route('categories.show', ['slug' => $category['slug'], 'gender' => $gender])
            : route('categories.show', $category['slug']);
    };
@endphp

<div
    id="{{ $id }}"
    role="menu"
    hidden
    class="absolute inset-x-0 top-full z-30 mt-0 flex w-full border-x border-b border-line bg-paper text-left text-sm font-normal normal-case tracking-normal shadow-sm"
    data-nav-dropdown-panel
    data-mega-menu
>
    @if ($columns === [])
        <p class="p-6 text-muted">No categories yet.</p>
    @else
        <div class="w-52 shrink-0 border-r border-line bg-paper py-3" role="tablist" aria-orientation="vertical">
            @foreach ($columns as $index => $column)
                <button
                    type="button"
                    role="tab"
                    class="flex w-full items-center justify-between px-4 py-3 text-left text-sm hover:bg-canvas"
                    data-mega-tab
                    data-mega-target="{{ $id }}-panel-{{ $index }}"
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                >
                    <span>{{ $column['root']['name'] }}</span>
                    <span aria-hidden="true" class="text-muted">›</span>
                </button>
            @endforeach
        </div>
        <div class="min-w-0 flex-1">
            @foreach ($columns as $index => $column)
                <div
                    id="{{ $id }}-panel-{{ $index }}"
                    data-mega-panel
                    class="p-6"
                    @if ($index !== 0) hidden @endif
                >
                    <a href="{{ $link($column['root']) }}" class="mb-4 inline-block text-[11px] font-semibold uppercase tracking-[0.16em] text-ink hover:text-muted">
                        {{ $column['root']['name'] }}
                    </a>
                    <div class="grid grid-cols-2 gap-x-8 gap-y-6 sm:grid-cols-3 lg:grid-cols-4">
                        @forelse ($column['groups'] as $group)
                            <div>
                                <a role="menuitem" href="{{ $link($group['heading']) }}" class="block font-medium text-ink hover:text-muted">
                                    {{ $group['heading']['name'] }}
                                </a>
                                @if ($group['children'] !== [])
                                    <ul class="mt-2 space-y-1.5">
                                        @foreach ($group['children'] as $child)
                                            <li>
                                                <a role="menuitem" href="{{ $link($child) }}" class="block text-muted hover:text-ink">
                                                    {{ $child['name'] }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted">No subcategories yet.</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
