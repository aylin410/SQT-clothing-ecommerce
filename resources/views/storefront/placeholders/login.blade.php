<x-layouts.storefront title="Sign in">
    <div class="mx-auto max-w-md px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Sign in</h1>
        <x-preview-notice class="mt-6" title="Coming Soon" message="Authentication is not enabled. This screen is a visual placeholder." />
        <form class="mt-8 space-y-4" onsubmit="return false;">
            <x-form-input name="email" type="email" label="Email" disabled />
            <x-form-input name="password" type="password" label="Password" disabled />
            <x-button variant="coming-soon" disabled>Sign in — Coming Soon</x-button>
        </form>
        <p class="mt-4 text-sm text-muted">Need an account? <a class="underline" href="{{ route('register') }}">Registration preview</a></p>
    </div>
</x-layouts.storefront>
