@props([
    'name',
    'label',
    'value' => '',
    'rows' => 8,
    'required' => false,
    'hint' => null,
])

<label class="block">
    <span class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</span>
    <textarea
        name="{{ $name }}"
        rows="{{ $rows }}"
        @required($required)
        {{ $attributes->class('w-full border border-line bg-paper px-3 py-2.5 text-sm leading-relaxed text-ink placeholder:text-neutral-400') }}
    >{{ $value }}</textarea>
    @if ($hint)
        <span class="mt-1.5 block text-xs text-muted">{{ $hint }}</span>
    @endif
</label>