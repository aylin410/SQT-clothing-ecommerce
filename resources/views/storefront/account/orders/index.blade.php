<x-layouts.account title="Orders">
    <h1 class="text-3xl font-medium">My orders</h1>
    <p class="mt-2 text-sm text-muted">Orders placed while signed in appear here.</p>

    @if ($orders->isEmpty())
        <div class="mt-8 border border-dashed border-line px-6 py-16 text-center">
            <p class="text-sm text-muted">You have not placed an order yet.</p>
            <div class="mt-5">
                <x-button href="{{ route('shop') }}">Start shopping</x-button>
            </div>
        </div>
    @else
        <ul class="mt-8 space-y-4">
            @foreach ($orders as $order)
                <li class="border border-line p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="font-medium">{{ $order->reference }}</p>
                            <p class="mt-1 text-sm text-muted">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$order->payment_status" />
                            <x-status-badge :status="$order->status" />
                        </div>
                    </div>
                    <div class="mt-4 flex gap-2 overflow-x-auto">
                        @foreach ($order->items as $item)
                            @php
                                $image = $item->product?->images->firstWhere('is_primary', true) ?? $item->product?->images->first();
                            @endphp
                            <div class="h-16 w-12 shrink-0 overflow-hidden border border-line bg-canvas">
                                @if ($image)
                                    <img src="{{ $image->url() }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-3 text-sm text-muted">
                        {{ $order->items->map(fn ($item) => $item->product_name.' × '.$item->quantity)->join(', ') }}
                    </p>
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <p class="font-medium">${{ number_format((float) $order->total, 2) }} {{ $order->currency }}</p>
                        <a href="{{ route('account.orders.show', $order) }}" class="text-sm underline-offset-4 hover:underline">View details</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.account>
