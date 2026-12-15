@props(['title' => 'Admin', 'preview' => false])

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} — VELORA Admin</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <a href="#admin-main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-ink focus:px-3 focus:py-2 focus:text-paper">Skip to content</a>
        <div class="min-h-screen md:grid md:grid-cols-[240px_1fr]">
            <aside class="border-b border-line bg-paper md:border-b-0 md:border-r">
                <div class="flex items-center justify-between px-5 py-5">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold tracking-[0.16em] uppercase">VELORA Admin</a>
                    <a href="{{ route('home') }}" class="text-xs text-muted md:hidden">Store</a>
                </div>
                <nav aria-label="Admin" class="flex gap-1 overflow-x-auto px-4 pb-4 text-sm whitespace-nowrap md:flex-col md:overflow-visible md:whitespace-normal">
                    @foreach ([
                        'admin.dashboard' => 'Overview',
                        'admin.products.index' => 'Products',
                        'admin.products.create' => 'Add product',
                        'admin.categories.index' => 'Categories',
                        'admin.inventory' => 'Inventory',
                        'admin.homepage.index' => 'Homepage',
                        'admin.orders' => 'Orders',
                        'admin.customers' => 'Customers',
                        'admin.messages.index' => 'Messages'.(($unreadMessageCount ?? 0) > 0 ? ' ('.$unreadMessageCount.')' : ''),
                        'admin.reports' => 'Reports',
                        'admin.settings' => 'Settings',
                    ] as $route => $label)
                        <a href="{{ route($route) }}" @class([
                            'px-3 py-2 hover:bg-canvas',
                            'bg-canvas font-medium' => request()->routeIs($route)
                                || ($route === 'admin.orders' && request()->routeIs('admin.orders.*'))
                                || ($route === 'admin.customers' && request()->routeIs('admin.customers.*'))
                                || ($route === 'admin.messages.index' && request()->routeIs('admin.messages.*')),
                        ])>{{ $label }}</a>
                    @endforeach
                </nav>
            </aside>
            <div>
                <header class="flex flex-col gap-3 border-b border-line bg-paper px-4 py-4 sm:flex-row sm:items-center sm:justify-between md:px-8">
                    <div>
                        <p class="text-xs uppercase tracking-[0.16em] text-muted">Store administration</p>
                        <h1 class="text-lg font-medium">{{ $title }}</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                        <span class="hidden text-muted sm:inline">{{ auth()->user()?->email }}</span>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="underline-offset-4 hover:underline">Sign out</button>
                        </form>
                        <a href="{{ route('home') }}" class="hidden hover:text-muted md:inline">View storefront</a>
                    </div>
                </header>
                <main id="admin-main" class="px-4 py-6 md:px-8 md:py-8">
                    @if (session('status'))
                        <p class="mb-6 border border-line bg-paper px-4 py-3 text-sm" role="status">{{ session('status') }}</p>
                    @endif
                    @if (session('error'))
                        <p class="mb-6 border border-line bg-paper px-4 py-3 text-sm text-red-800" role="alert">{{ session('error') }}</p>
                    @endif
                    @if ($errors->any())
                        <div class="mb-6 border border-line bg-paper px-4 py-3 text-sm text-red-800" role="alert">
                            <p class="font-medium">Please fix the following:</p>
                            <ul class="mt-2 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
