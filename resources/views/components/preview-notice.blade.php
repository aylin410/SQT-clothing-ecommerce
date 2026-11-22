@props([
    'title' => 'Layout preview',
    'message' => 'Sample presentation data for UI review. This is not loaded from MySQL and is not a completed catalog.',
])

<div {{ $attributes->class('border border-line bg-canvas px-4 py-3 text-sm text-muted') }} role="status">
    <p class="font-medium text-ink">{{ $title }}</p>
    <p class="mt-1">{{ $message }}</p>
</div>
