<x-layouts.account title="Profile">
    <h1 class="text-3xl font-medium">Profile</h1>
    <p class="mt-2 text-sm text-muted">Update the name and email on your customer account.</p>

    <section class="mt-8 border border-line p-6">
        <h2 class="text-lg font-medium">Personal information</h2>
        <form method="POST" action="{{ route('account.profile.update') }}" class="mt-5 space-y-4">
            @csrf
            @method('PUT')
            <x-form-input name="name" label="Name" :value="old('name', $user->name)" required autocomplete="name" />
            @error('name')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <x-form-input name="email" label="Email" type="email" :value="old('email', $user->email)" required autocomplete="email" />
            @error('email')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <x-button type="submit">Save changes</x-button>
        </form>
    </section>

    <section class="mt-6 border border-line p-6">
        <h2 class="text-lg font-medium">Password</h2>
        <form method="POST" action="{{ route('account.password.update') }}" class="mt-5 space-y-4">
            @csrf
            @method('PUT')
            <x-form-input name="current_password" label="Current password" type="password" required autocomplete="current-password" />
            @error('current_password')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <x-form-input name="password" label="New password" type="password" required autocomplete="new-password" />
            @error('password')
                <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            <x-form-input name="password_confirmation" label="Confirm new password" type="password" required autocomplete="new-password" />
            <x-button type="submit">Update password</x-button>
        </form>
    </section>
</x-layouts.account>
