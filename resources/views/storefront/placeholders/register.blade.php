<x-layouts.storefront title="Create account">
    <div class="mx-auto max-w-md px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Create account</h1>
        <x-preview-notice class="mt-6" title="Coming Soon" message="Registration does not create users yet." />
        <form class="mt-8 space-y-4" onsubmit="return false;">
            <x-form-input name="name" label="Name" disabled />
            <x-form-input name="email" type="email" label="Email" disabled />
            <x-form-input name="password" type="password" label="Password" disabled />
            <x-button variant="coming-soon" disabled>Create account — Coming Soon</x-button>
        </form>
    </div>
</x-layouts.storefront>
