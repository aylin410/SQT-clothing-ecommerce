@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'disabled' => false,
    'required' => false,
])

<label class="block">
    <span class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</span>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ $value }}"
        @disabled($disabled)
        @required($required)
        {{ $attributes->class('w-full border border-line bg-paper px-3 py-2.5 text-sm text-ink placeholder:text-neutral-400 disabled:bg-canvas disabled:text-muted') }}
    >
</label>
