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
            <div class="mx-auto grid max-w-[1400px] grid-cols-[minmax(0,1fr)_auto] items-center gap-x-2 gap-y-3 px-4 py-3 md:grid-cols-[1fr_auto_1fr] md:gap-x-4 md:px-8">
                <form action="{{ route('shop') }}" method="get" class="col-span-full row-start-2 min-w-0 w-full md:col-span-1 md:col-start-1 md:row-start-1 md:max-w-xs" role="search">
                    <label for="header-search" class="sr-only">Search</label>
                    <input id="header-search" name="q" type="search" placeholder="Search" class="w-full min-w-0 border border-line bg-paper px-3 py-2 text-sm" value="{{ request('q') }}">
                </form>
                <div class="min-w-0 justify-self-start md:col-start-2 md:justify-self-center">
                    <x-storefront.logo class="h-auto w-32 max-w-full object-contain sm:w-36 md:h-20 md:w-auto md:max-w-[280px]" />
                </div>
                <div class="col-start-2 flex shrink-0 items-center justify-end gap-0 md:col-start-3">
                    @if (Auth::check() && Auth::user()->role === \App\Enums\UserRole::Customer)
                        <x-storefront.icon-link href="{{ route('account.dashboard') }}" label="My Account" icon="account" />
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                            @csrf
                            <button type="submit" class="px-2 py-2 text-xs text-muted hover:text-ink">
                                Log out
                            </button>
                        </form>
                    @elseif (! Auth::check())
                        <x-storefront.icon-link href="{{ route('login') }}" label="Login" icon="account" />
                    @endif
                    <x-storefront.icon-link href="{{ route('wishlist') }}" label="Wishlist, {{ $wishlistCount }} {{ $wishlistCount === 1 ? 'item' : 'items' }}" icon="wishlist" :count="$wishlistCount" />
                    <x-storefront.icon-link href="{{ route('cart') }}" label="Cart, {{ $cartItemCount }} {{ $cartItemCount === 1 ? 'item' : 'items' }}" icon="cart" :count="$cartItemCount" data-cart-count="{{ $cartItemCount }}" />
                    <details class="relative lg:hidden">
                        <summary class="relative z-50 inline-flex h-11 w-11 cursor-pointer list-none items-center justify-center bg-paper text-ink hover:text-muted" aria-label="Open menu">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                            <span class="sr-only">Menu</span>
                        </summary>
                        <x-storefront.mobile-nav :categories="$navigationCategories" />
                    </details>
                </div>
            </div>
            <nav aria-label="Primary" class="relative mx-auto hidden max-w-[1400px] flex-wrap items-center justify-center gap-x-8 gap-y-2 px-4 pb-3 text-[12px] font-medium uppercase tracking-[0.16em] lg:flex">
                <a class="hover:text-muted" href="{{ route('collections.show', 'new-arrivals') }}">New Arrivals</a>
                <button type="button" class="text-[12px] font-medium uppercase tracking-[0.16em] hover:text-muted" aria-expanded="false" aria-haspopup="menu" aria-controls="women-menu" data-nav-dropdown-trigger>
                    Women
                </button>
                <button type="button" class="text-[12px] font-medium uppercase tracking-[0.16em] hover:text-muted" aria-expanded="false" aria-haspopup="menu" aria-controls="men-menu" data-nav-dropdown-trigger>
                    Men
                </button>
                <a class="hover:text-muted" href="{{ route('collections.show', 'fall-winter') }}">Fall / Winter</a>
                <a class="hover:text-muted" href="{{ route('collections.show', 'spring-summer') }}">Spring / Summer</a>
                <x-storefront.category-menu :categories="$navigationCategories" gender="women" id="women-menu" />
                <x-storefront.category-menu :categories="$navigationCategories" gender="men" id="men-menu" />
            </nav>
        </header>
        <main id="main">
            @if (session('status') || session('error'))
                <div class="mx-auto max-w-[1400px] space-y-3 px-4 pt-4 md:px-8">
                    @if (session('status'))
                        <p class="border border-line bg-canvas px-4 py-3 text-sm" role="status">{{ session('status') }}</p>
                    @endif
                    @if (session('error'))
                        <p class="border border-line bg-canvas px-4 py-3 text-sm text-red-800" role="alert">{{ session('error') }}</p>
                    @endif
                </div>
            @endif
            {{ $slot }}
        </main>
        <footer class="mt-20 border-t border-line">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 md:grid-cols-4 md:px-6">
                <div>
                    <p class="text-sm font-semibold tracking-[0.2em]">{{ $storeSettings->store_name }}</p>
                    <p class="mt-3 text-sm text-muted">Everyday Style, Effortlessly.</p>
                    @if ($storeSettings->contact_email)
                        <p class="mt-3 text-xs text-muted">{{ $storeSettings->contact_email }}</p>
                    @endif
                    @if ($storeSettings->contact_phone)
                        <p class="text-xs text-muted">{{ $storeSettings->contact_phone }}</p>
                    @endif
                    @if ($storeSettings->store_address)
                        <p class="text-xs text-muted">{{ $storeSettings->store_address }}</p>
                    @endif
                    <p class="mt-3 text-xs text-muted">An educational clothing storefront for everyday style.</p>
                </div>
                <div>
                    <p class="text-sm font-medium">Shop</p>
                    <ul class="mt-3 space-y-2 text-sm text-muted">
                        <li><a class="hover:text-ink" href="{{ route('collections.show', 'women') }}">Women</a></li>
                        <li><a class="hover:text-ink" href="{{ route('collections.show', 'men') }}">Men</a></li>
                        <li><a class="hover:text-ink" href="{{ route('shop') }}">All products</a></li>
                        @foreach ($navigationCategories as $category)
                            @if (((int) ($category['depth'] ?? 0)) === 0)
                                <li><a class="hover:text-ink" href="{{ route('categories.show', $category['slug']) }}">{{ $category['name'] }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-medium">Help</p>
                    <ul class="mt-3 space-y-2 text-sm text-muted">
                        <li><a class="hover:text-ink" href="{{ route('faq') }}">FAQ</a></li>
                        <li><a class="hover:text-ink" href="{{ route('shipping') }}">Shipping & returns</a></li>
                        <li><a class="hover:text-ink" href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-medium">Project</p>
                    <ul class="mt-3 space-y-2 text-sm text-muted">
                        <li><a class="hover:text-ink" href="{{ route('about') }}">About us</a></li>
                        <li><a class="hover:text-ink" href="{{ route('admin.dashboard') }}">Admin</a></li>
                    </ul>
                </div>
            </div>
            <p class="border-t border-line py-4 text-center text-xs text-muted">{{ $storeSettings->store_name }} — educational clothing storefront.</p>
        </footer>
    </body>
</html>
