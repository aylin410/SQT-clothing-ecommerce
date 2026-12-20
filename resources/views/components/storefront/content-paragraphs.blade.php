@props(['paragraphs' => []])

<div {{ $attributes->class('space-y-4 text-muted leading-7') }}>
    @foreach ($paragraphs as $paragraph)
        <p>{{ $paragraph }}</p>
    @endforeach
</div>