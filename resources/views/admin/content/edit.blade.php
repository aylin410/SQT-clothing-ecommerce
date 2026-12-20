<x-layouts.admin title="About & privacy">
    <p class="max-w-2xl text-sm text-muted">Edit the About page and privacy policy shown on the storefront. Use a blank line between paragraphs.</p>

    <form method="POST" action="{{ route('admin.content.update') }}" class="mt-8 max-w-2xl space-y-6 border border-line bg-paper p-6">
        @csrf
        @method('PUT')

        <fieldset class="space-y-4">
            <legend class="text-sm font-medium text-ink">About page</legend>
            <x-form-textarea
                name="about_body"
                label="About content"
                :rows="10"
                :value="old('about_body', $aboutBody)"
                hint="Shown on /about. Store name in the heading is still taken from Settings."
                required
            />
        </fieldset>

        <fieldset class="space-y-4 border-t border-line pt-6">
            <legend class="text-sm font-medium text-ink">Privacy policy</legend>
            <x-form-textarea
                name="privacy_policy_body"
                label="Privacy policy content"
                :rows="14"
                :value="old('privacy_policy_body', $privacyPolicyBody)"
                hint="Shown on /privacy. Linked in the site footer on every page."
                required
            />
        </fieldset>

        <x-button type="submit">Save content</x-button>
    </form>
</x-layouts.admin>