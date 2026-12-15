<x-layouts.admin title="Settings">
    <p class="max-w-2xl text-sm text-muted">These values appear on the storefront and control future checkout shipping. Existing orders keep the shipping amount recorded at purchase.</p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-8 max-w-xl space-y-4 border border-line bg-paper p-6">
        @csrf
        @method('PUT')
        <x-form-input name="store_name" label="Store name" :value="old('store_name', $settings->store_name)" required />
        <x-form-input name="contact_email" label="Contact email" type="email" :value="old('contact_email', $settings->contact_email)" required />
        <x-form-input name="contact_phone" label="Contact phone" type="tel" :value="old('contact_phone', $settings->contact_phone)" />
        <x-form-input name="store_address" label="Store address" :value="old('store_address', $settings->store_address)" />
        <x-form-input name="shipping_flat_fee" label="Flat shipping fee (USD)" type="number" step="0.01" min="0" :value="old('shipping_flat_fee', $settings->shipping_flat_fee ?? \App\Services\Checkout\ShippingCalculator::FLAT_RATE)" required />
        <x-form-input name="free_shipping_threshold" label="Free shipping threshold (optional)" type="number" step="0.01" min="0" :value="old('free_shipping_threshold', $settings->free_shipping_threshold)" />
        <p class="text-xs text-muted">Leave the threshold empty to always charge the flat fee. Subtotals at or above the threshold ship free on new checkouts.</p>
        <x-button type="submit">Save settings</x-button>
    </form>
</x-layouts.admin>
