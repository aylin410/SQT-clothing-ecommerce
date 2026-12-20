<x-layouts.admin :title="$message->subject">
    <p class="text-sm">
        <a href="{{ route('admin.messages.index') }}" class="text-muted underline-offset-4 hover:text-ink hover:underline">Back to messages</a>
    </p>

    <section class="mt-6 border border-line bg-paper p-5 text-sm">
        <p class="text-xs uppercase tracking-[0.12em] text-muted">
            {{ $message->isRead() ? 'Read' : 'Unread' }}
            @if ($message->hasReplies())
                · Replied
            @else
                · Awaiting reply
            @endif
            · {{ $message->created_at->format('d M Y H:i') }}
        </p>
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

    <section class="mt-8" aria-label="Conversation">
        <h2 class="text-lg font-medium">Reply history</h2>
        @if ($message->replies->isEmpty())
            <p class="mt-4 border border-dashed border-line bg-paper px-4 py-8 text-center text-sm text-muted">No replies have been saved for this message.</p>
        @else
            <ol class="mt-4 space-y-4">
                @foreach ($message->replies as $reply)
                    <li class="border border-line bg-paper p-5 text-sm">
                        <p class="text-xs uppercase tracking-[0.12em] text-muted">{{ $reply->author?->name ?? 'Administrator' }} · {{ $reply->created_at->format('d M Y H:i') }}</p>
                        <p class="mt-3 whitespace-pre-wrap leading-6">{{ $reply->body }}</p>
                        <p class="mt-3 text-xs text-muted">Saved in the admin panel. Not emailed.</p>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>

    <section class="mt-8 border border-line bg-paper p-5">
        <h2 class="text-lg font-medium">Send reply</h2>
        <p class="mt-2 text-sm text-muted">Replies are stored locally. Outbound email is not configured, so the customer will not receive this message by email.</p>
        <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="mt-4">
            @csrf
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="reply-body">Reply</label>
            <textarea id="reply-body" name="body" rows="6" required class="w-full border border-line bg-paper px-3 py-2 text-sm">{{ old('body') }}</textarea>
            <div class="mt-4">
                <x-button type="submit">Save Reply</x-button>
            </div>
        </form>
    </section>
</x-layouts.admin>
