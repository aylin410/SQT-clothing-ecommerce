@props(['status'])

@php
    $label = is_object($status) && method_exists($status, 'label')
        ? $status->label()
        : (is_object($status) && isset($status->name) ? $status->name : (string) $status);
    $tone = match (is_object($status) ? $status->value ?? strtolower($label) : strtolower($label)) {
        'paid', 'fulfilled', 'delivered' => 'border-ink bg-ink text-paper',
        'cancelled', 'failed', 'unpaid' => 'border-line bg-canvas text-muted',
        default => 'border-line bg-paper text-ink',
    };
@endphp

<span {{ $attributes->class('inline-flex items-center border px-2 py-0.5 text-xs uppercase tracking-[0.12em] '.$tone) }}>
    {{ $label }}
</span>
