<x-layouts.storefront title="FAQ">
    <div class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Frequently asked questions</h1>
        <dl class="mt-10 space-y-8">
            <div>
                <dt class="font-medium">Do you ship with a real carrier?</dt>
                <dd class="mt-2 text-sm text-muted">No. Shipping is a store setting used at checkout. Order status is updated in the admin panel and is not connected to a carrier.</dd>
            </div>
            <div>
                <dt class="font-medium">How much is shipping?</dt>
                <dd class="mt-2 text-sm text-muted">
                    The current flat fee is ${{ number_format((float) $settings->shipping_flat_fee, 2) }}.
                    @if ($settings->free_shipping_threshold)
                        Orders with a subtotal of ${{ number_format((float) $settings->free_shipping_threshold, 2) }} or more ship free.
                    @endif
                    Historical orders keep the shipping amount recorded at purchase.
                </dd>
            </div>
            <div>
                <dt class="font-medium">Is payment real?</dt>
                <dd class="mt-2 text-sm text-muted">No. Checkout uses a simulated success or decline outcome. No card numbers are collected.</dd>
            </div>
            <div>
                <dt class="font-medium">Are products stored in the database?</dt>
                <dd class="mt-2 text-sm text-muted">Yes. The shop, product pages, and admin catalog read from MySQL.</dd>
            </div>
            <div>
                <dt class="font-medium">Can I save favorites?</dt>
                <dd class="mt-2 text-sm text-muted">Yes. Guests use a session wishlist. Signing in saves those products to the customer account.</dd>
            </div>
            <div>
                <dt class="font-medium">How do I send a message?</dt>
                <dd class="mt-2 text-sm text-muted">Use the Contact page. Messages are stored for administrators and are not emailed.</dd>
            </div>
        </dl>
    </div>
</x-layouts.storefront>
