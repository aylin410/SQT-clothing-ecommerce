<x-layouts.storefront title="Shopping cart">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <h1 class="text-3xl font-medium">Shopping cart</h1>

        @if ($lines->isEmpty())
            <div class="mt-8 border border-dashed border-line px-6 py-16 text-center">
                <p class="text-sm text-muted">Your cart is empty.</p>
                <div class="mt-6">
                    <x-button href="{{ route('shop') }}">Continue shopping</x-button>
                </div>
            </div>
        @else
            <ul class="mt-8 divide-y divide-line border-y border-line md:hidden">
                @foreach ($lines as $line)
                    <li class="py-5">
                        <p class="font-medium">{{ $line['product_name'] }}</p>
                        <p class="mt-1 text-sm text-muted">{{ $line['color'] }} · {{ $line['size'] }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.12em] text-muted">SKU {{ $line['sku'] }}</p>
                        <div class="mt-3 flex items-baseline justify-between text-sm">
                            <span class="text-muted">${{ number_format($line['unit_price'], 2) }}</span>
                            <span class="font-medium">${{ number_format($line['line_total'], 2) }}</span>
                        </div>
                        <form method="POST" action="{{ route('cart.items.update', $line['variant']) }}" class="mt-3 flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <label class="sr-only" for="quantity-mobile-{{ $line['variant']->id }}">Quantity for {{ $line['product_name'] }}</label>
                            <input
                                id="quantity-mobile-{{ $line['variant']->id }}"
                                name="quantity"
                                type="number"
                                min="1"
                                max="{{ $line['variant']->stock_quantity }}"
                                value="{{ $line['quantity'] }}"
                                class="w-20 border border-line bg-paper px-3 py-2 text-sm"
                            >
                            <x-button type="submit" variant="ghost">Update</x-button>
                        </form>
                        <p class="mt-2 text-xs text-muted">{{ $line['variant']->stock_quantity }} in stock</p>
                        <form method="POST" action="{{ route('cart.items.destroy', $line['variant']) }}" class="mt-3">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-muted underline-offset-4 hover:text-ink hover:underline">Remove</button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 hidden overflow-x-auto md:block">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-line text-xs uppercase tracking-[0.14em] text-muted">
                        <tr>
                            <th class="py-3 pr-4 font-medium">Item</th>
                            <th class="py-3 pr-4 font-medium">Price</th>
                            <th class="py-3 pr-4 font-medium">Quantity</th>
                            <th class="py-3 text-right font-medium">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lines as $line)
                            <tr class="border-b border-line align-top">
                                <td class="py-5 pr-4">
                                    <p class="font-medium">{{ $line['product_name'] }}</p>
                                    <p class="mt-1 text-muted">{{ $line['color'] }} · {{ $line['size'] }}</p>
                                    <p class="mt-1 text-xs uppercase tracking-[0.12em] text-muted">SKU {{ $line['sku'] }}</p>
                                    <form method="POST" action="{{ route('cart.items.destroy', $line['variant']) }}" class="mt-3">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-muted underline-offset-4 hover:text-ink hover:underline">Remove</button>
                                    </form>
                                </td>
                                <td class="py-5 pr-4">${{ number_format($line['unit_price'], 2) }}</td>
                                <td class="py-5 pr-4">
                                    <form method="POST" action="{{ route('cart.items.update', $line['variant']) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="quantity-{{ $line['variant']->id }}">Quantity for {{ $line['product_name'] }}</label>
                                        <input
                                            id="quantity-{{ $line['variant']->id }}"
                                            name="quantity"
                                            type="number"
                                            min="1"
                                            max="{{ $line['variant']->stock_quantity }}"
                                            value="{{ $line['quantity'] }}"
                                            class="w-20 border border-line bg-paper px-3 py-2 text-sm"
                                        >
                                        <x-button type="submit" variant="ghost">Update</x-button>
                                    </form>
                                    <p class="mt-2 text-xs text-muted">{{ $line['variant']->stock_quantity }} in stock</p>
                                </td>
                                <td class="py-5 text-right font-medium">${{ number_format($line['line_total'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-10 w-full max-w-sm border border-line p-6 md:ml-auto">
                <div class="flex items-baseline justify-between">
                    <p class="text-sm text-muted">Total</p>
                    <p class="text-xl font-medium">${{ number_format($total, 2) }}</p>
                </div>
                <p class="mt-2 text-xs text-muted">Taxes and shipping are calculated at checkout.</p>
                <div class="mt-6">
                    <x-button href="{{ route('checkout') }}" class="w-full">Continue to checkout</x-button>
                </div>
                <p class="mt-4 text-center text-sm">
                    <a href="{{ route('shop') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Continue shopping</a>
                </p>
            </div>
        @endif
    </div>
</x-layouts.storefront>
