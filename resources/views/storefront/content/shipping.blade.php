<x-layouts.storefront title="Shipping and returns">
    <article class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Shipping & returns</h1>
        @php
            $shippingSentence = 'Checkout uses a simulated payment and a configurable shipping fee. The current flat rate is $'.number_format((float) $settings->shipping_flat_fee, 2);
            if ($settings->free_shipping_threshold) {
                $shippingSentence .= ', with free shipping on subtotals of $'.number_format((float) $settings->free_shipping_threshold, 2).' or more';
            }
            $shippingSentence .= '. Delivery status is updated in the admin panel and does not connect to a real carrier.';
        @endphp
        <p class="mt-6 text-muted leading-7">{{ $shippingSentence }}</p>
        <h2 class="mt-10 text-xl font-medium">Returns</h2>
        <p class="mt-3 text-muted leading-7">This course storefront does not process carrier returns. Order status can be updated in the admin panel. There is no automated refund or pickup service.</p>
    </article>
</x-layouts.storefront>
