<x-layouts.storefront title="About us">
    <article class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">About {{ $settings->store_name }}</h1>
        <p class="mt-6 text-muted leading-7">{{ $settings->store_name }} is an educational clothing storefront built for a Software Quality and Testing course. Catalog, checkout, customer accounts, and administration run against a local MySQL database.</p>
        <p class="mt-4 text-muted leading-7">You can browse products, save a wishlist, check out as a guest or with an account, and place a simulated payment. Admin users manage products, orders, customers, reports, store settings, and contact messages.</p>
    </article>
</x-layouts.storefront>
