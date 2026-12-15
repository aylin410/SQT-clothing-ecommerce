<x-layouts.storefront title="Contact">
    <div class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Contact</h1>
        <div class="mt-4 space-y-1 text-muted">
            <p>{{ $settings->store_name }}</p>
            @if ($settings->contact_email)
                <p>{{ $settings->contact_email }}</p>
            @endif
            @if ($settings->contact_phone)
                <p>{{ $settings->contact_phone }}</p>
            @endif
            @if ($settings->store_address)
                <p>{{ $settings->store_address }}</p>
            @endif
        </div>
        <p class="mt-4 text-sm text-muted">Messages are stored for the store administrators. This form does not send email.</p>

        <form method="POST" action="{{ route('contact.store') }}" class="mt-8 space-y-4">
            @csrf
            <x-form-input name="name" label="Name" :value="$name" required autocomplete="name" />
            @error('name')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <x-form-input name="email" type="email" label="Email" :value="$email" required autocomplete="email" />
            @error('email')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <x-form-input name="subject" label="Subject" :value="old('subject')" required />
            @error('subject')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <label class="block">
                <span class="mb-1.5 block text-sm font-medium">Message</span>
                <textarea name="message" rows="5" required class="w-full border border-line bg-paper px-3 py-2.5 text-sm">{{ old('message') }}</textarea>
            </label>
            @error('message')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <x-button type="submit">Send message</x-button>
        </form>
    </div>
</x-layouts.storefront>
