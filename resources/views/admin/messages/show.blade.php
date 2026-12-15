<x-layouts.admin :title="$message->subject">
    <p class="text-sm">
        <a href="{{ route('admin.messages.index') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to messages</a>
    </p>

    <section class="mt-6 border border-line bg-paper p-5 text-sm">
        <p class="text-xs uppercase tracking-[0.12em] text-muted">{{ $message->isRead() ? 'Read' : 'Unread' }} · {{ $message->created_at->format('d M Y H:i') }}</p>
        <p class="mt-4 font-medium">{{ $message->name }}</p>
        <p class="mt-1 text-muted">{{ $message->email }}</p>
        <h2 class="mt-6 text-lg font-medium">{{ $message->subject }}</h2>
        <p class="mt-4 whitespace-pre-wrap leading-6">{{ $message->body }}</p>
        <div class="mt-6 flex flex-wrap gap-3">
            @if ($message->isRead())
                <form method="POST" action="{{ route('admin.messages.unread', $message) }}">
                    @csrf
                    @method('PATCH')
                    <x-button type="submit" variant="secondary">Mark unread</x-button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                    @csrf
                    @method('PATCH')
                    <x-button type="submit" variant="secondary">Mark read</x-button>
                </form>
            @endif
        </div>
    </section>
</x-layouts.admin>
