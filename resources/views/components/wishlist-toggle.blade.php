@props(['productId', 'productSlug', 'wished' => false])

<form method="POST" action="{{ route('wishlist.toggle', $productSlug) }}" {{ $attributes }}>
    @csrf
    <button
        type="submit"
        class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-paper/80 {{ $wished ? 'text-red-600' : 'text-muted hover:text-ink' }}"
        aria-pressed="{{ $wished ? 'true' : 'false' }}"
        aria-label="{{ $wished ? 'Remove from wishlist' : 'Save to wishlist' }}"
    >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5" class="h-5 w-5 {{ $wished ? 'stroke-red-600' : 'fill-none stroke-current' }}" fill="{{ $wished ? 'currentColor' : 'none' }}" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
        </svg>
    </button>
</form>
