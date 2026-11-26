<x-layouts.storefront title="My Account">
    <div class="mx-auto max-w-3xl px-4 py-16 md:px-6">
        <h1 class="text-3xl font-medium">My Account</h1>

        @if (session('success'))
            <p class="mt-4 border border-green-300 bg-green-50 p-3 text-sm text-green-800">
                {{ session('success') }}
            </p>
        @endif

        <div class="mt-8 border border-line p-6">
            <h2 class="text-lg font-medium">Personal Information</h2>

            <form method="POST" action="{{ route('account.profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1 block text-sm text-muted">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="w-full border border-line bg-paper px-3 py-2.5 text-sm"
                    >
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1 block text-sm text-muted">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="w-full border border-line bg-paper px-3 py-2.5 text-sm"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <x-button type="submit">Save Changes</x-button>
            </form>
        </div>


<div class="mt-6 border border-line p-6">
    <h2 class="text-lg font-medium">Change Password</h2>

    @if (session('password_success'))
        <p class="mt-4 border border-green-300 bg-green-50 p-3 text-sm text-green-800">
            {{ session('password_success') }}
        </p>
    @endif

    <form method="POST" action="{{ route('account.password.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="current_password" class="mb-1 block text-sm text-muted">
                Current Password
            </label>
            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="w-full border border-line bg-paper px-3 py-2.5 text-sm">
            @error('current_password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm text-muted">
                New Password
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full border border-line bg-paper px-3 py-2.5 text-sm">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm text-muted">
                Confirm New Password
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full border border-line bg-paper px-3 py-2.5 text-sm">
        </div>

        <x-button type="submit">Update Password</x-button>
    </form>
</div>


        <div class="mt-6 border border-line p-6">
            <h2 class="font-medium">Addresses</h2>
            <p class="mt-2 text-sm text-muted">
                Address management will be available soon.
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <x-button type="submit">Logout</x-button>
        </form>
    </div>
</x-layouts.storefront>
