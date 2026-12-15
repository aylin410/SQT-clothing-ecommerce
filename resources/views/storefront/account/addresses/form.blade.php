<x-layouts.account :title="$address->exists ? 'Edit address' : 'Add address'">
    <p class="text-sm">
        <a href="{{ route('account.addresses.index') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to addresses</a>
    </p>
    <h1 class="mt-4 text-3xl font-medium">{{ $address->exists ? 'Edit address' : 'Add address' }}</h1>

    <form method="POST" action="{{ $address->exists ? route('account.addresses.update', $address) : route('account.addresses.store') }}" class="mt-8 max-w-xl space-y-4 border border-line p-6">
        @csrf
        @if ($address->exists)
            @method('PUT')
        @endif
        <x-form-input name="recipient_name" label="Recipient name" :value="old('recipient_name', $address->recipient_name)" required autocomplete="name" />
        @error('recipient_name')
            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
        <x-form-input name="phone" label="Phone" type="tel" :value="old('phone', $address->phone)" required autocomplete="tel" />
        @error('phone')
            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
        <x-form-input name="address_line" label="Address" :value="old('address_line', $address->address_line)" required autocomplete="street-address" />
        @error('address_line')
            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-form-input name="city" label="City" :value="old('city', $address->city)" required autocomplete="address-level2" />
                @error('city')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <x-form-input name="postal_code" label="Postal code" :value="old('postal_code', $address->postal_code)" required autocomplete="postal-code" />
                @error('postal_code')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <x-form-input name="country" label="Country" :value="old('country', $address->country)" required autocomplete="country-name" />
        @error('country')
            <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default))>
            Set as default delivery address
        </label>
        <x-button type="submit">{{ $address->exists ? 'Save address' : 'Add address' }}</x-button>
    </form>
</x-layouts.account>
