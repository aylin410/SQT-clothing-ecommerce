<x-layouts.storefront title="Customer profile">
    <div class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Customer profile</h1>
        <x-preview-notice class="mt-6" title="Coming Soon" message="Profile and address management require accounts in Phase 2." />
        <div class="mt-8 grid gap-4 md:grid-cols-2">
            <div class="border border-line p-6">
                <h2 class="font-medium">Details</h2>
                <p class="mt-2 text-sm text-muted">Name, email, and password will appear here.</p>
            </div>
            <div class="border border-line p-6">
                <h2 class="font-medium">Addresses</h2>
                <p class="mt-2 text-sm text-muted">Saved shipping addresses will appear here.</p>
            </div>
        </div>
        <x-button class="mt-6" variant="coming-soon" disabled>Save profile — Coming Soon</x-button>
    </div>
</x-layouts.storefront>
