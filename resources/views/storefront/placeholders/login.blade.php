<x-layouts.storefront title="Sign in">
    <div class="mx-auto max-w-md px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">Sign in</h1>
        <p class="mt-2 text-sm text-muted">Access your orders, addresses, and saved wishlist.</p>

        <form class="mt-8 space-y-4" method="POST" action="{{ route('login.store') }}">
            @csrf

            <x-form-input
                name="email"
                type="email"
                label="Email"
                :value="old('email')"
                required
                autocomplete="email"
            />

            @error('email')
                <p class="text-sm text-red-800" role="alert">{{ $message }}</p>
            @enderror

            <x-form-input
                name="password"
                type="password"
                label="Password"
                required
                autocomplete="current-password"
            />

            @error('password')
                <p class="text-sm text-red-800" role="alert">{{ $message }}</p>
            @enderror

            <x-button type="submit">Sign in</x-button>
        </form>

        <p class="mt-4 text-sm text-muted">
            Need an account?
            <a class="text-ink underline-offset-4 hover:underline" href="{{ route('register') }}">Create account</a>
        </p>
    </div>
</x-layouts.storefront>
