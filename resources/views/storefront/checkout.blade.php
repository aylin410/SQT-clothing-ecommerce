<x-layouts.storefront title="Checkout">
    <div class="mx-auto max-w-6xl px-4 py-10 md:px-6">
        <p class="text-sm">
            <a href="{{ route('cart') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to cart</a>
        </p>
        <h1 class="mt-4 text-3xl font-medium">Checkout</h1>
        <p class="mt-2 max-w-2xl text-sm text-muted">Review your order and enter delivery details. Payment is simulated for this course project. No real card is charged.</p>
        @if ($isGuest)
            <p class="mt-4 max-w-2xl text-sm text-muted">Already have an account? <a href="{{ route('login') }}" class="text-ink underline-offset-4 hover:underline">Sign in</a> to prefill your contact details. You can also continue as a guest without creating an account.</p>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-10 grid items-start gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)]" data-checkout-form>
            @csrf
            <input type="hidden" name="placement_key" value="{{ $placementKey }}">

            <div class="space-y-8">
                <section class="border border-line p-6">
                    <h2 class="text-lg font-medium">Contact</h2>
                    <div class="mt-6 space-y-4">
                        <x-form-input name="customer_name" label="Full name" :value="$customerName" required autocomplete="name" />
                        @error('customer_name')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                        <x-form-input name="customer_email" label="Email" type="email" :value="$customerEmail" required autocomplete="email" />
                        @error('customer_email')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="border border-line p-6">
                    <h2 class="text-lg font-medium">Delivery address</h2>
                    @if (! $isGuest)
                        <fieldset class="mt-6 space-y-3" data-saved-addresses>
                            <legend class="text-sm font-medium">Use a saved address</legend>
                            @forelse ($addresses as $address)
                                <label class="flex cursor-pointer items-start gap-3 border border-line px-3 py-3">
                                    <input
                                        class="mt-1"
                                        type="radio"
                                        name="saved_address_id"
                                        value="{{ $address->id }}"
                                        data-recipient="{{ $address->recipient_name }}"
                                        data-phone="{{ $address->phone }}"
                                        data-line="{{ $address->address_line }}"
                                        data-city="{{ $address->city }}"
                                        data-postal="{{ $address->postal_code }}"
                                        data-country="{{ $address->country }}"
                                        @checked((int) $selectedAddressId === (int) $address->id)
                                    >
                                    <span class="text-sm">
                                        <span class="block font-medium">{{ $address->recipient_name }}@if ($address->is_default) <span class="text-xs uppercase tracking-[0.12em] text-muted">Default</span>@endif</span>
                                        <span class="mt-1 block text-muted">{{ $address->address_line }}, {{ $address->city }} {{ $address->postal_code }}</span>
                                    </span>
                                </label>
                            @empty
                                <p class="text-sm text-muted">No saved addresses yet. <a href="{{ route('account.addresses.create') }}" class="text-ink underline-offset-4 hover:underline">Add one in your account</a>, or enter an address below.</p>
                            @endforelse
                            <label class="flex cursor-pointer items-start gap-3 border border-line px-3 py-3">
                                <input class="mt-1" type="radio" name="saved_address_id" value="" data-manual @checked($selectedAddressId === null || $selectedAddressId === '')>
                                <span class="text-sm">
                                    <span class="block font-medium">Enter a new address</span>
                                    <span class="mt-1 block text-muted">Type the delivery details in the fields below.</span>
                                </span>
                            </label>
                        </fieldset>
                    @endif
                    <div class="mt-6 space-y-4">
                        <x-form-input name="shipping_name" label="Recipient name" :value="$shippingName" required autocomplete="shipping name" />
                        @error('shipping_name')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                        <x-form-input name="shipping_phone" label="Phone" type="tel" :value="$shippingPhone" required autocomplete="tel" />
                        @error('shipping_phone')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                        <x-form-input name="shipping_address_line" label="Address" :value="$shippingAddressLine" required autocomplete="street-address" />
                        @error('shipping_address_line')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <x-form-input name="shipping_city" label="City" :value="$shippingCity" required autocomplete="address-level2" />
                                @error('shipping_city')
                                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <x-form-input name="shipping_postal_code" label="Postal code" :value="$shippingPostalCode" required autocomplete="postal-code" />
                                @error('shipping_postal_code')
                                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <x-form-input name="shipping_country" label="Country" :value="$shippingCountry" required autocomplete="country-name" />
                        @error('shipping_country')
                            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="border border-line p-6" aria-labelledby="demo-payment-heading">
                    <h2 id="demo-payment-heading" class="text-lg font-medium">Simulated payment</h2>
                    <p class="mt-2 text-sm text-muted">This is a course demo. Choose an outcome below. No card number, CVV, or bank details are collected or stored, and no real money is moved.</p>
                    <fieldset class="mt-6 space-y-3">
                        <legend class="text-sm font-medium">Payment outcome</legend>
                        <label class="flex cursor-pointer items-start gap-3 border border-line px-3 py-3">
                            <input class="mt-1" type="radio" name="payment_method" value="demo_success" @checked(old('payment_method', 'demo_success') === 'demo_success') required>
                            <span>
                                <span class="block text-sm font-medium">Demo success</span>
                                <span class="block text-sm text-muted">Simulates an approved payment and places the order.</span>
                            </span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 border border-line px-3 py-3">
                            <input class="mt-1" type="radio" name="payment_method" value="demo_decline" @checked(old('payment_method') === 'demo_decline')>
                            <span>
                                <span class="block text-sm font-medium">Demo decline</span>
                                <span class="block text-sm text-muted">Simulates a declined payment. The cart is kept and no order is created.</span>
                            </span>
                        </label>
                    </fieldset>
                    @error('payment_method')
                        <p class="mt-3 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                    <div class="mt-6">
                        <x-button type="submit" class="w-full" data-checkout-submit>Place order</x-button>
                    </div>
                </section>
            </div>

            <aside class="border border-line p-6 lg:sticky lg:top-8">
                <h2 class="text-lg font-medium">Order summary</h2>
                <ul class="mt-6 divide-y divide-line">
                    @foreach ($quote->lines as $line)
                        @php
                            $product = $line['variant']->product;
                            $image = $product?->images->firstWhere('is_primary', true) ?? $product?->images->first();
                        @endphp
                        <li class="flex gap-4 py-4 first:pt-0">
                            <div class="h-20 w-16 shrink-0 overflow-hidden border border-line bg-canvas">
                                @if ($image)
                                    <img src="{{ $image->url() }}" alt="{{ $line['product_name'] }}" class="h-full w-full object-cover">
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-medium">{{ $line['product_name'] }}</p>
                                <p class="mt-1 text-sm text-muted">{{ $line['color'] }} · {{ $line['size'] }}</p>
                                <p class="mt-1 text-xs uppercase tracking-[0.12em] text-muted">SKU {{ $line['sku'] }}</p>
                                <p class="mt-1 text-sm text-muted">Qty {{ $line['quantity'] }} · ${{ number_format($line['unit_price'], 2) }}</p>
                            </div>
                            <p class="shrink-0 text-sm font-medium">${{ number_format($line['line_total'], 2) }}</p>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-6 space-y-2 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-muted">Subtotal</dt>
                        <dd>${{ number_format($quote->subtotal, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted">Shipping</dt>
                        <dd>${{ number_format($quote->shippingCost, 2) }}</dd>
                    </div>
                    <div class="flex justify-between text-base font-medium">
                        <dt>Total ({{ $quote->currency }})</dt>
                        <dd>${{ number_format($quote->total, 2) }}</dd>
                    </div>
                </dl>
                <p class="mt-4 text-xs text-muted">Prices are calculated on the server from the current catalog and cart. Shipping is ${{ number_format($quote->shippingCost, 2) }} for this order based on store settings.</p>
            </aside>
        </form>
    </div>
    <script>
        const form = document.querySelector('[data-checkout-form]');
        form?.addEventListener('submit', function () {
            const button = this.querySelector('[data-checkout-submit]');
            if (button instanceof HTMLButtonElement) {
                button.disabled = true;
                button.textContent = 'Placing order…';
            }
        });
        form?.querySelector('[data-saved-addresses]')?.addEventListener('change', function (event) {
            const input = event.target;
            if (! (input instanceof HTMLInputElement) || input.name !== 'saved_address_id') {
                return;
            }
            if (input.dataset.manual !== undefined) {
                return;
            }
            const set = (name, value) => {
                const field = form.querySelector(`[name="${name}"]`);
                if (field instanceof HTMLInputElement) {
                    field.value = value ?? '';
                }
            };
            set('shipping_name', input.dataset.recipient);
            set('shipping_phone', input.dataset.phone);
            set('shipping_address_line', input.dataset.line);
            set('shipping_city', input.dataset.city);
            set('shipping_postal_code', input.dataset.postal);
            set('shipping_country', input.dataset.country);
        });
    </script>
</x-layouts.storefront>
