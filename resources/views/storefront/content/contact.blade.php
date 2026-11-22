<x-layouts.storefront title="Contact">
    <div class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Contact</h1>
        <p class="mt-4 text-muted">For the course project, messages are not stored. The form is disabled until a later phase.</p>
        <form class="mt-8 space-y-4" onsubmit="return false;">
            <x-form-input name="name" label="Name" disabled />
            <x-form-input name="email" type="email" label="Email" disabled />
            <label class="block">
                <span class="mb-1.5 block text-sm font-medium">Message</span>
                <textarea disabled class="w-full border border-line bg-canvas px-3 py-2.5 text-sm text-muted" rows="5"></textarea>
            </label>
            <x-button variant="coming-soon" disabled>Send message — Coming Soon</x-button>
        </form>
    </div>
</x-layouts.storefront>
