@php
    $customer = Auth::guard('web')->user();
    $isCustomer = $customer !== null && $customer->role === \App\Enums\UserRole::Customer;
@endphp

@if ($isCustomer)
    <details class="relative">
        <summary class="inline-flex h-11 cursor-pointer list-none items-center gap-1.5 px-2 text-ink hover:text-muted" aria-label="My Account">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 shrink-0" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            <span class="hidden text-xs font-medium uppercase tracking-[0.12em] sm:inline">My Account</span>
        </summary>
        <div class="absolute right-0 z-50 mt-1 w-52 border border-line bg-paper py-2 text-sm">
            <a href="{{ route('account.dashboard') }}" class="block px-4 py-2 hover:bg-canvas">Account overview</a>
            <a href="{{ route('account.orders.index') }}" class="block px-4 py-2 hover:bg-canvas">Orders</a>
            <form method="POST" action="{{ route('logout') }}" class="border-t border-line">
                @csrf
                <button type="submit" class="block w-full px-4 py-2 text-left text-muted hover:bg-canvas hover:text-ink">
                    Log out
                </button>
            </form>
        </div>
    </details>
@else
    <a href="{{ route('login') }}" class="inline-flex h-11 items-center gap-1.5 px-2 text-ink hover:text-muted" aria-label="Login">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 shrink-0" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
        </svg>
        <span class="hidden text-xs font-medium uppercase tracking-[0.12em] sm:inline">Login</span>
    </a>
@endif
