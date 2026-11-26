<x-layouts.storefront title="Create account">
    <div class="mx-auto max-w-md px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Create account</h1>

        <form class="mt-8 space-y-4" method="POST" action="{{ route('register.store') }}">
            @csrf

            <x-form-input
                name="name"
                label="Name"
                :value="old('name')"
                required
                autocomplete="name"
            />

            @error('name')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <x-form-input
                name="email"
                type="email"
                label="Email"
                :value="old('email')"
                required
                autocomplete="email"
            />

            @error('email')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <x-form-input
                name="password"
                type="password"
                label="Password"
                required
                autocomplete="new-password"
            />

            @error('password')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <x-form-input
                name="password_confirmation"
                type="password"
                label="Confirm Password"
                required
                autocomplete="new-password"
            />

            <x-button type="submit">Create account</x-button>
        </form>

        <p class="mt-4 text-sm text-muted">
            Already have an account?
            <a class="underline" href="{{ route('login') }}">Sign in</a>
        </p>
    </div>
</x-layouts.storefront>
