<x-layouts.admin title="Store settings" :preview="true">
    <form class="max-w-lg space-y-4" onsubmit="return false;">
        <x-form-input name="store_name" label="Store name" value="SQT Clothing" disabled />
        <x-form-input name="support_email" type="email" label="Support email" value="support@example.test" disabled />
        <x-button variant="coming-soon" disabled>Save settings — Coming Soon</x-button>
    </form>
</x-layouts.admin>
