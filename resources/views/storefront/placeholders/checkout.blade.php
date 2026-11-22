<x-layouts.storefront title="Checkout">
    <div class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Checkout</h1>
        <x-preview-notice class="mt-6" title="Coming Soon" message="Simulated payment and order creation are Phase 3. This form does not submit." />
        <form class="mt-8 space-y-4" onsubmit="return false;">
            <x-form-input name="name" label="Full name" disabled value="" />
            <x-form-input name="address" label="Shipping address" disabled />
            <x-form-input name="card" label="Payment (simulated)" disabled placeholder="Not connected" />
            <x-button variant="coming-soon" disabled>Place order — Coming Soon</x-button>
        </form>
    </div>
</x-layouts.storefront>
