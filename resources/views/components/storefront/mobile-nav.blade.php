@props(['categories'])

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

    $link = function (array $category, string $gender): string {
        return route('categories.show', ['slug' => $category['slug'], 'gender' => $gender]);
    };
@endphp

<nav class="fixed inset-0 z-40 flex flex-col bg-paper" aria-label="Mobile" data-mobile-nav>
    <p class="border-b border-line px-4 py-3 pr-14 text-xs font-medium uppercase tracking-[0.16em]">Menu</p>
    <div class="relative min-h-0 flex-1 overflow-hidden">
        <div class="absolute inset-0 overflow-y-auto" data-mobile-panel="root">
            <ul class="divide-y divide-line text-sm">
                <li>
                    <a href="{{ route('collections.show', 'new-arrivals') }}" class="flex items-center justify-between px-4 py-4">New Arrivals</a>
                </li>
                <li>
                    <button type="button" class="flex w-full items-center justify-between px-4 py-4 text-left" data-mobile-panel-open="women">
                        <span>Women</span>
                        <span aria-hidden="true" class="text-muted">›</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="flex w-full items-center justify-between px-4 py-4 text-left" data-mobile-panel-open="men">
                        <span>Men</span>
                        <span aria-hidden="true" class="text-muted">›</span>
                    </button>
                </li>
                <li>
                    <a href="{{ route('collections.show', 'fall-winter') }}" class="flex items-center justify-between px-4 py-4">Fall / Winter</a>
                </li>
                <li>
                    <a href="{{ route('collections.show', 'spring-summer') }}" class="flex items-center justify-between px-4 py-4">Spring / Summer</a>
                </li>
            </ul>
        </div>

        @foreach (['women' => 'Women', 'men' => 'Men'] as $gender => $genderLabel)
            <div class="absolute inset-0 overflow-y-auto bg-paper" data-mobile-panel="{{ $gender }}" hidden>
                <button type="button" class="flex w-full items-center gap-2 border-b border-line px-4 py-3 text-left text-sm text-muted" data-mobile-panel-back="root">
                    <span aria-hidden="true">‹</span> Menu
                </button>
                <ul class="divide-y divide-line text-sm">
                    <li>
                        <a href="{{ route('collections.show', $gender) }}" class="block px-4 py-4 font-medium">Shop all {{ $genderLabel }}</a>
                    </li>
                    @forelse ($columns as $index => $column)
                        <li>
                            @if ($column['groups'] !== [])
                                <button type="button" class="flex w-full items-center justify-between px-4 py-4 text-left" data-mobile-panel-open="{{ $gender }}-{{ $index }}">
                                    <span>{{ $column['root']['name'] }}</span>
                                    <span aria-hidden="true" class="text-muted">›</span>
                                </button>
                            @else
                                <a href="{{ $link($column['root'], $gender) }}" class="block px-4 py-4">{{ $column['root']['name'] }}</a>
                            @endif
                        </li>
                    @empty
                        <li class="px-4 py-4 text-muted">No categories yet.</li>
                    @endforelse
                </ul>
            </div>

            @foreach ($columns as $index => $column)
                <div class="absolute inset-0 overflow-y-auto bg-paper" data-mobile-panel="{{ $gender }}-{{ $index }}" hidden>
                    <button type="button" class="flex w-full items-center gap-2 border-b border-line px-4 py-3 text-left text-sm text-muted" data-mobile-panel-back="{{ $gender }}">
                        <span aria-hidden="true">‹</span> {{ $genderLabel }}
                    </button>
                    <ul class="divide-y divide-line text-sm">
                        <li>
                            <a href="{{ $link($column['root'], $gender) }}" class="block px-4 py-4 font-medium">All {{ $column['root']['name'] }}</a>
                        </li>
                        @foreach ($column['groups'] as $groupIndex => $group)
                            <li>
                                @if ($group['children'] !== [])
                                    <button type="button" class="flex w-full items-center justify-between px-4 py-4 text-left" data-mobile-panel-open="{{ $gender }}-{{ $index }}-{{ $groupIndex }}">
                                        <span>{{ $group['heading']['name'] }}</span>
                                        <span aria-hidden="true" class="text-muted">›</span>
                                    </button>
                                @else
                                    <a href="{{ $link($group['heading'], $gender) }}" class="block px-4 py-4">{{ $group['heading']['name'] }}</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                @foreach ($column['groups'] as $groupIndex => $group)
                    @if ($group['children'] !== [])
                        <div class="absolute inset-0 overflow-y-auto bg-paper" data-mobile-panel="{{ $gender }}-{{ $index }}-{{ $groupIndex }}" hidden>
                            <button type="button" class="flex w-full items-center gap-2 border-b border-line px-4 py-3 text-left text-sm text-muted" data-mobile-panel-back="{{ $gender }}-{{ $index }}">
                                <span aria-hidden="true">‹</span> {{ $column['root']['name'] }}
                            </button>
                            <ul class="divide-y divide-line text-sm">
                                <li>
                                    <a href="{{ $link($group['heading'], $gender) }}" class="block px-4 py-4 font-medium">All {{ $group['heading']['name'] }}</a>
                                </li>
                                @foreach ($group['children'] as $child)
                                    <li>
                                        <a href="{{ $link($child, $gender) }}" class="block px-4 py-4 text-muted">{{ $child['name'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            @endforeach
        @endforeach
    </div>
</nav>
