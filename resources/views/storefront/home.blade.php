<x-layouts.storefront>
    @php
        $swatches = ['#d6d3d1', '#c4b8ae', '#a8a29e', '#78716c', '#e7e5e4'];
    @endphp

    <section class="bg-canvas">
        <a href="{{ $hero?->link_url ?: route('shop') }}" class="relative block min-h-[320px] sm:min-h-[420px] md:min-h-[560px]">
            @if ($hero?->hasImage())
                <x-storefront.responsive-image :section="$hero" :alt="$hero->title" />
            @else
                <div class="absolute inset-0 bg-[#eceae6]"></div>
            @endif
            <div class="relative mx-auto flex min-h-[320px] max-w-[1400px] flex-col justify-end px-4 py-10 text-ink sm:min-h-[420px] sm:px-6 sm:py-16 md:min-h-[560px] md:px-12">
                @if ($hero?->eyebrow)
                    <p class="text-xs uppercase tracking-[0.22em]">{{ $hero->eyebrow }}</p>
                @endif
                <h1 class="mt-3 max-w-xl text-3xl font-medium tracking-tight sm:text-4xl md:text-6xl">{{ $hero->title ?? 'Everyday Style, Effortlessly.' }}</h1>
                @if ($hero?->description)
                    <p class="mt-4 max-w-lg text-sm md:text-base">{{ $hero->description }}</p>
                @endif
                <span class="mt-6 text-xs uppercase tracking-[0.18em] underline underline-offset-4">{{ $hero->link_label ?? 'Discover' }}</span>
            </div>
        </a>
    </section>

    <section class="mx-auto grid max-w-[1400px] gap-3 px-3 py-3 md:grid-cols-3">
        @forelse ($tiles as $tile)
            <a href="{{ $tile->link_url ?: route('shop') }}" class="group relative block aspect-[4/5] w-full overflow-hidden bg-[#ddd9d4] md:aspect-[3/4]">
                @if ($tile->hasImage())
                    <x-storefront.responsive-image :section="$tile" :alt="$tile->title" class="object-top transition-transform duration-300 group-hover:scale-[1.02]" />
                @else
                    <div class="absolute inset-0" style="background-color: {{ $swatches[$loop->index % count($swatches)] }}"></div>
                @endif
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/45 to-transparent p-6 text-white">
                    @if ($tile->eyebrow)
                        <p class="text-[11px] uppercase tracking-[0.18em]">{{ $tile->eyebrow }}</p>
                    @endif
                    <h2 class="mt-1 text-2xl font-medium">{{ $tile->title }}</h2>
                    <span class="mt-2 inline-block text-xs uppercase tracking-[0.16em] underline underline-offset-4">{{ $tile->link_label ?: 'Discover' }}</span>
                </div>
            </a>
        @empty
            <p class="p-6 text-sm text-muted">Add homepage tiles in the admin.</p>
        @endforelse
    </section>

    <section class="mx-auto grid max-w-[1400px] gap-3 px-3 md:grid-cols-2">
        @foreach ($editorials as $block)
            <a href="{{ $block->link_url ?: route('shop') }}" class="relative block min-h-[320px] overflow-hidden bg-[#cfc8c0] sm:min-h-[420px]">
                @if ($block->hasImage())
                    <x-storefront.responsive-image :section="$block" :alt="$block->title" />
                @endif
                <div class="absolute inset-x-0 bottom-0 p-5 text-ink sm:p-8 {{ $block->hasImage() ? 'bg-white/85' : '' }}">
                    @if ($block->eyebrow)
                        <p class="text-xs uppercase tracking-[0.18em] text-muted">{{ $block->eyebrow }}</p>
                    @endif
                    <h2 class="mt-2 text-2xl font-medium sm:text-3xl">{{ $block->title }}</h2>
                    @if ($block->description)
                        <p class="mt-2 max-w-md text-sm text-muted">{{ $block->description }}</p>
                    @endif
                    <span class="mt-4 inline-block text-xs uppercase tracking-[0.16em] underline underline-offset-4">{{ $block->link_label ?: 'Discover' }}</span>
                </div>
            </a>
        @endforeach
    </section>

    <section class="mx-auto max-w-[1400px] px-4 py-14 md:px-8">
        <div class="mb-8 flex items-end justify-between">
            <h2 class="text-xl font-medium uppercase tracking-[0.14em]">New pieces</h2>
            <a href="{{ route('collections.show', 'new-arrivals') }}" class="text-xs uppercase tracking-[0.14em] underline underline-offset-4">View all</a>
        </div>
        <x-product-grid class="lg:grid-cols-4" :products="$featured" />
    </section>

    @if ($story)
        <section class="border-t border-line">
            <div class="mx-auto max-w-3xl px-6 py-16 text-center">
                <h2 class="text-2xl font-medium">{{ $story->title }}</h2>
                <p class="mt-4 text-sm leading-7 text-muted">{{ $story->description }}</p>
                @if ($story->link_url)
                    <a href="{{ $story->link_url }}" class="mt-6 inline-block text-xs uppercase tracking-[0.16em] underline underline-offset-4">{{ $story->link_label ?: 'Read more' }}</a>
                @endif
            </div>
        </section>
    @endif
</x-layouts.storefront>
