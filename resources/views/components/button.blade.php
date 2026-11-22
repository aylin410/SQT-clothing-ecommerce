@props([
    'variant' => 'primary',
    'href' => null,
    'disabled' => false,
])

@php
    $classes = match ($variant) {
        'secondary' => 'border border-ink bg-paper text-ink hover:bg-canvas',
        'ghost' => 'border border-line bg-transparent text-ink hover:border-ink',
        'coming-soon' => 'cursor-not-allowed border border-line bg-canvas text-muted',
        default => 'border border-ink bg-ink text-paper hover:bg-neutral-800',
    };

    $base = 'inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-medium tracking-wide transition-colors disabled:cursor-not-allowed disabled:opacity-60';
@endphp

@if ($href && ! $disabled && $variant !== 'coming-soon')
    <a href="{{ $href }}" {{ $attributes->class($base.' '.$classes) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $attributes->get('type', 'button') }}" @disabled($disabled || $variant === 'coming-soon') {{ $attributes->except('type')->class($base.' '.$classes) }}>
        {{ $slot }}
    </button>
@endif
