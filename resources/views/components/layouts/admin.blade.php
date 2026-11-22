@props(['title' => 'Admin preview'])

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} — SQT Admin Preview</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <a href="#admin-main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-ink focus:px-3 focus:py-2 focus:text-paper">Skip to content</a>
        <div class="min-h-screen md:grid md:grid-cols-[240px_1fr]">
            <aside class="border-b border-line bg-paper md:border-b-0 md:border-r">
                <div class="flex items-center justify-between px-5 py-5">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold tracking-[0.16em] uppercase">SQT Admin</a>
                    <a href="{{ route('home') }}" class="text-xs text-muted md:hidden">Store</a>
                </div>
                <nav aria-label="Admin preview" class="flex flex-wrap gap-2 px-4 pb-4 text-sm md:flex-col md:gap-1">
                    @foreach ([
                        'admin.dashboard' => 'Overview',
                        'admin.products.index' => 'Products',
                        'admin.products.create' => 'Add product',
                        'admin.categories.index' => 'Categories',
                        'admin.inventory' => 'Inventory',
                        'admin.orders' => 'Orders',
                        'admin.customers' => 'Customers',
                        'admin.reports' => 'Reports',
                        'admin.settings' => 'Settings',
                        'admin.homepage.index' => 'Homepage',
                    ] as $route => $label)
                        <a href="{{ route($route) }}" @class([
                            'px-3 py-2 hover:bg-canvas',
                            'bg-canvas font-medium' => request()->routeIs($route),
                        ])>{{ $label }}</a>
                    @endforeach
                </nav>
            </aside>
            <div>
                <header class="flex items-center justify-between border-b border-line bg-paper px-4 py-4 md:px-8">
                    <div>
                        <p class="text-xs uppercase tracking-[0.16em] text-muted">Design preview</p>
                        <h1 class="text-lg font-medium">{{ $title }}</h1>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <span class="text-muted">Not signed in</span>
                        <a href="{{ route('home') }}" class="hover:text-muted">View storefront</a>
                    </div>
                </header>
                <main id="admin-main" class="px-4 py-6 md:px-8 md:py-8">
                    <x-preview-notice
                        class="mb-6"
                        title="Admin UI preview — not secured"
                        message="These pages are layout studies. There is no authentication, no database writes, and no privileged actions. Do not treat this as a production admin."
                    />
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
