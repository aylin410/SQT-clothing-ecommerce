@props([
    'section',
    'alt' => '',
])

@php
    $desktop = $section->imageUrl('desktop');
    $tablet = $section->imageUrl('tablet');
    $mobile = $section->imageUrl('mobile');
@endphp

@if ($desktop || $tablet || $mobile)
    <picture>
        @if ($desktop)
            <source media="(min-width: 1024px)" srcset="{{ $desktop }}">
        @endif
        @if ($tablet || $desktop)
            <source media="(min-width: 768px)" srcset="{{ $tablet ?? $desktop }}">
        @endif
        <img
            src="{{ $mobile ?? $tablet ?? $desktop }}"
            alt="{{ $alt }}"
            {{ $attributes->class('absolute inset-0 h-full w-full object-cover') }}
        >
    </picture>
@endif
