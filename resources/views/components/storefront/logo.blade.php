@props([
    'class' => 'h-16 w-auto max-w-[240px] object-contain md:h-20 md:max-w-[280px]',
])

<a href="{{ route('home') }}" {{ $attributes->class('inline-flex shrink-0 items-center justify-center') }}>
    <img
        src="{{ asset('images/velora-logo.png') }}"
        alt="VELORA"
        class="{{ $class }}"
        width="560"
        height="140"
    >
    <span class="sr-only">VELORA home</span>
</a>
