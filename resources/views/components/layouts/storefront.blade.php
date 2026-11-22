@props(['title' => null])

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ? $title.' | VELORA' : 'VELORA | Modern Clothing & Everyday Style' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper text-ink">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-ink focus:px-3 focus:py-2 focus:text-paper">Skip to content</a>
        <header class="border-b border-line bg-paper">
            <div class="mx-auto grid max-w-[1400px] grid-cols-[1fr_auto_1fr] items-center gap-3 px-4 py-3 md:px-8">
                <form action="{{ route('shop') }}" method="get" class="hidden max-w-xs md:block" role="search">
                    <label for="header-search" class="sr-only">Search</label>
                    <input id="header-search" name="q" type="search" placeholder="Search for shirts, trousers..." class="w-full border border-line bg-paper px-3 py-2 text-sm" value="{{ request('q') }}">
                </form>
                <div class="col-start-2 justify-self-center">
                    <x-storefront.logo />
                </div>
                <div class="col-start-3 flex items-center justify-end gap-4 text-sm">
                    <a href="{{ route('login') }}" class="hover:text-muted" aria-label="Account">Account</a>
                    <a href="{{ route('wishlist') }}" class="hover:text-muted" aria-label="Wishlist">Wishlist</a>
                    <a href="{{ route('cart') }}" class="hover:text-muted" aria-label="Cart">Cart</a>
                    <details class="relative lg:hidden">
                        <summary class="cursor-pointer list-none font-medium">Menu</summary>
                        <nav class="absolute right-0 z-30 mt-3 w-64 border border-line bg-paper p-4 shadow-sm" aria-label="Mobile">
                            <div class="flex flex-col gap-3 text-sm">
                                <a href="{{ route('collections.show', 'new-arrivals') }}">New Arrivals</a>
                                <a href="{{ route('collections.show', 'women') }}">Women</a>
                                <a href="{{ route('collections.show', 'men') }}">Men</a>
                                <a href="{{ route('collections.show', 'fall-winter') }}">Fall / Winter</a>
                                <p class="pt-2 text-xs uppercase tracking-[0.14em] text-muted">Products</p>
                                @forelse ($navigationCategories as $category)
                                    <a class="pl-2" href="{{ route('categories.show', $category['slug']) }}">{{ $category['name'] }}</a>
                                @empty
                                    <p class="pl-2 text-muted">No categories yet.</p>
                                @endforelse
                                <form action="{{ route('shop') }}" method="get" class="pt-2 md:hidden">
                                    <label for="mobile-search" class="sr-only">Search</label>
                                    <input id="mobile-search" name="q" type="search" placeholder="Search" class="w-full border border-line px-3 py-2 text-sm">
                                </form>
                            </div>
                        </nav>
                    </details>
                </div>
            </div>
            <nav aria-label="Primary" class="mx-auto hidden max-w-[1400px] items-center justify-center gap-8 px-4 pb-3 text-[12px] font-medium uppercase tracking-[0.16em] lg:flex">
                <a class="hover:text-muted" href="{{ route('collections.show', 'new-arrivals') }}">New Arrivals</a>
                <a class="hover:text-muted" href="{{ route('collections.show', 'women') }}">Women</a>
                <a class="hover:text-muted" href="{{ route('collections.show', 'men') }}">Men</a>
                <a class="hover:text-muted" href="{{ route('collections.show', 'fall-winter') }}">Fall / Winter</a>
                <div class="relative normal-case tracking-normal" data-nav-dropdown>
                    <button type="button" class="text-[12px] font-medium uppercase tracking-[0.16em] hover:text-muted" aria-expanded="false" aria-haspopup="menu" aria-controls="products-menu" data-nav-dropdown-trigger>
                        Products
                    </button>
                    <div id="products-menu" role="menu" hidden class="absolute left-1/2 z-30 mt-3 min-w-[12rem] -translate-x-1/2 border border-line bg-paper py-2 text-left text-sm normal-case tracking-normal shadow-sm" data-nav-dropdown-panel>
                        @forelse ($navigationCategories as $category)
                            <a role="menuitem" class="block px-4 py-2 hover:bg-canvas" href="{{ route('categories.show', $category['slug']) }}">{{ $category['name'] }}</a>
                        @empty
                            <p class="px-4 py-2 text-muted">No categories yet.</p>
                        @endforelse
                    </div>
                </div>
            </nav>
        </header>
        <main id="main">
            {{ $slot }}
        </main>
        <footer class="mt-20 border-t border-line">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-4 md:px-6">
                <div>
                    <p class="text-sm font-semibold tracking-[0.2em]">VELORA</p>
                    <p class="mt-3 text-sm text-muted">Everyday Style, Effortlessly.</p>
                    <p class="mt-3 text-xs text-muted">Educational SQT course storefront. Catalog data is a layout preview until Phase 1B.</p>
                </div>
                <div>
                    <p class="text-sm font-medium">Shop</p>
                    <ul class="mt-3 space-y-2 text-sm text-muted">
                        <li><a href="{{ route('collections.show', 'women') }}">Women</a></li>
                        <li><a href="{{ route('collections.show', 'men') }}">Men</a></li>
                        <li><a href="{{ route('shop') }}">All products</a></li>
                        @foreach ($navigationCategories as $category)
                            <li><a href="{{ route('categories.show', $category['slug']) }}">{{ $category['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-medium">Help</p>
                    <ul class="mt-3 space-y-2 text-sm text-muted">
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="{{ route('shipping') }}">Shipping & returns</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-medium">Project</p>
                    <ul class="mt-3 space-y-2 text-sm text-muted">
                        <li><a href="{{ route('about') }}">About us</a></li>
                        <li><a href="{{ route('admin.dashboard') }}">Admin preview</a></li>
                    </ul>
                </div>
            </div>
            <p class="border-t border-line py-4 text-center text-xs text-muted">VELORA — educational storefront. UI preview only.</p>
        </footer>
    </body>
</html>
