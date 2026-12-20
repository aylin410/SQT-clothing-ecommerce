@props(['title' => 'Admin', 'preview' => false])

@php
    $unreadSuffix = (($unreadMessageCount ?? 0) > 0) ? ' ('.$unreadMessageCount.')' : '';
    $navGroups = [
        [
            'heading' => 'Overview',
            'items' => [
                ['route' => 'admin.dashboard', 'label' => 'Overview', 'icon' => 'overview', 'active' => 'admin.dashboard'],
            ],
        ],
        [
            'heading' => 'Product management',
            'items' => [
                ['route' => 'admin.products.index', 'label' => 'Products', 'icon' => 'products', 'active' => 'admin.products.*'],
                ['route' => 'admin.categories.index', 'label' => 'Categories', 'icon' => 'categories', 'active' => 'admin.categories.*'],
                ['route' => 'admin.inventory', 'label' => 'Inventory', 'icon' => 'inventory', 'active' => 'admin.inventory*'],
            ],
        ],
        [
            'heading' => 'Order & shipping management',
            'items' => [
                ['route' => 'admin.orders', 'label' => 'Orders', 'icon' => 'orders', 'active' => 'admin.orders*'],
                ['route' => 'admin.shipments.index', 'label' => 'Shipping & Delivery', 'icon' => 'shipping', 'active' => 'admin.shipments.*'],
            ],
        ],
        [
            'heading' => 'Customer management',
            'items' => [
                ['route' => 'admin.customers', 'label' => 'Users', 'icon' => 'users', 'active' => 'admin.customers*'],
                ['route' => 'admin.messages.index', 'label' => 'Messages'.$unreadSuffix, 'icon' => 'messages', 'active' => 'admin.messages.*'],
            ],
        ],
        [
            'heading' => 'Site management',
            'items' => [
                ['route' => 'admin.homepage.index', 'label' => 'Homepage', 'icon' => 'homepage', 'active' => 'admin.homepage.*'],
                ['route' => 'admin.content.edit', 'label' => 'About & privacy', 'icon' => 'content', 'active' => 'admin.content.*'],
                ['route' => 'admin.settings', 'label' => 'Settings', 'icon' => 'settings', 'active' => 'admin.settings*'],
            ],
        ],
        [
            'heading' => 'Analytics',
            'items' => [
                ['route' => 'admin.reports', 'label' => 'Reports', 'icon' => 'reports', 'active' => 'admin.reports'],
            ],
        ],
    ];
@endphp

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
            <aside class="flex max-h-[70vh] flex-col border-b border-line bg-paper md:sticky md:top-0 md:max-h-screen md:h-screen md:border-b-0 md:border-r">
                <div class="flex items-center justify-between px-5 py-5">
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold tracking-[0.16em] uppercase">VELORA Admin</a>
                </div>
                <nav aria-label="Admin" class="min-h-0 flex-1 overflow-y-auto px-3 pb-3 text-sm">
                    @foreach ($navGroups as $group)
                        <div @class(['mt-4 border-t border-line pt-4' => ! $loop->first, 'pt-0' => $loop->first])>
                            <p class="px-3 pb-2 text-[10px] font-medium uppercase tracking-[0.16em] text-muted">{{ $group['heading'] }}</p>
                            <div class="flex flex-col gap-0.5">
                                @foreach ($group['items'] as $item)
                                    @php $isActive = request()->routeIs($item['active']); @endphp
                                    <a
                                        href="{{ route($item['route']) }}"
                                        @if ($isActive) aria-current="page" @endif
                                        @class([
                                            'flex items-center gap-2 px-3 py-1.5 hover:bg-canvas',
                                            'bg-canvas font-medium' => $isActive,
                                        ])
                                    >
                                        <x-admin.nav-icon :name="$item['icon']" />
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>
                <div class="mt-auto border-t border-line px-3 py-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-1.5 text-sm hover:bg-canvas">
                        <x-admin.nav-icon name="storefront" />
                        <span>View storefront</span>
                    </a>
                </div>
            </aside>
            <div>
                <header class="flex flex-col gap-3 border-b border-line bg-paper px-4 py-4 sm:flex-row sm:items-center sm:justify-between md:px-8">
                    <div>
                        <p class="text-xs uppercase tracking-[0.16em] text-muted">Store administration</p>
                        <h1 class="text-lg font-medium">{{ $title }}</h1>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                        <span class="hidden text-muted sm:inline">{{ auth('admin')->user()?->email }}</span>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="underline-offset-4 hover:underline">Sign out</button>
                        </form>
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
