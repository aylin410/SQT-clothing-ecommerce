@props(['points', 'valueKey' => 'revenue', 'empty' => 'No sales in this period.'])

@php
    $values = collect($points)->map(fn ($point) => (float) $point->{$valueKey});
    $max = max($values->max() ?? 0, 1);
@endphp

@if ($values->sum() <= 0)
    <p class="border border-dashed border-line px-4 py-10 text-center text-sm text-muted">{{ $empty }}</p>
@else
    <div class="flex h-40 items-end gap-1 border border-line bg-paper px-3 py-3" role="img" aria-label="Sales chart">
        @foreach ($points as $point)
            @php
                $height = max(2, (int) round(((float) $point->{$valueKey} / $max) * 100));
            @endphp
            <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-1">
                <div class="w-full bg-ink" style="height: {{ $height }}%"></div>
                <span class="hidden text-[10px] text-muted sm:block">{{ \Illuminate\Support\Carbon::parse($point->date)->format('d') }}</span>
            </div>
        @endforeach
    </div>
@endif
