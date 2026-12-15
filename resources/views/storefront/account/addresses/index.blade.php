<x-layouts.account title="Addresses">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-medium">Addresses</h1>
            <p class="mt-2 text-sm text-muted">Saved delivery addresses can be selected at checkout.</p>
        </div>
        <x-button href="{{ route('account.addresses.create') }}">Add address</x-button>
    </div>

    @if ($addresses->isEmpty())
        <div class="mt-8 border border-dashed border-line px-6 py-16 text-center">
            <p class="text-sm text-muted">No saved addresses yet.</p>
            <div class="mt-5">
                <x-button href="{{ route('account.addresses.create') }}" variant="secondary">Add your first address</x-button>
            </div>
        </div>
    @else
        <ul class="mt-8 grid gap-4 md:grid-cols-2">
            @foreach ($addresses as $address)
                <li class="border border-line p-5">
                    @if ($address->is_default)
                        <p class="text-xs uppercase tracking-[0.14em] text-muted">Default</p>
                    @endif
                    <p class="mt-1 font-medium">{{ $address->recipient_name }}</p>
                    <p class="mt-2 text-sm text-muted">{{ $address->phone }}</p>
                    <p class="mt-1 text-sm text-muted">{{ $address->address_line }}</p>
                    <p class="text-sm text-muted">{{ $address->city }} {{ $address->postal_code }}</p>
                    <p class="text-sm text-muted">{{ $address->country }}</p>
                    <div class="mt-4 flex flex-wrap gap-3 text-sm">
                        <a href="{{ route('account.addresses.edit', $address) }}" class="underline-offset-4 hover:underline">Edit</a>
                        @unless ($address->is_default)
                            <form method="POST" action="{{ route('account.addresses.default', $address) }}">
                                @csrf
                                <button type="submit" class="underline-offset-4 hover:underline">Set as default</button>
                            </form>
                        @endunless
                        <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('Remove this address?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-muted underline-offset-4 hover:text-ink hover:underline">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-layouts.account>
