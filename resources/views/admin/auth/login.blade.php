<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin sign in — VELORA</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-4 py-12">
            <p class="text-xs uppercase tracking-[0.16em] text-muted">VELORA</p>
            <h1 class="mt-2 text-2xl font-medium">Administrator sign in</h1>
            <p class="mt-2 text-sm text-muted">Staff access only. Customer accounts are not part of this phase.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-4 border border-line bg-paper p-6">
                @csrf
                <x-form-input name="email" label="Email" type="email" :value="old('email')" required autocomplete="username" />
                @error('email')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
                <x-form-input name="password" label="Password" type="password" required autocomplete="current-password" />
                @error('password')
                    <p class="text-sm text-red-700" role="alert">{{ $message }}</p>
                @enderror
                <button type="submit" class="inline-flex w-full items-center justify-center border border-ink bg-ink px-5 py-2.5 text-sm font-medium text-paper">Sign in</button>
            </form>
            <a href="{{ route('home') }}" class="mt-6 text-sm underline-offset-4 hover:underline">Back to storefront</a>
        </main>
    </body>
</html>
