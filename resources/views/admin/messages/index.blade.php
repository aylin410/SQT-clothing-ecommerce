<x-layouts.admin title="Messages">
    <form method="GET" action="{{ route('admin.messages.index') }}" class="mb-6 flex flex-col gap-3 md:flex-row md:flex-wrap md:items-end">
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="message-search">Search</label>
            <input id="message-search" type="search" name="q" value="{{ $search }}" placeholder="Name, email, or subject" class="w-full border border-line bg-paper px-3 py-2 text-sm md:w-72">
        </div>
        <div>
            <label class="mb-1.5 block text-xs uppercase tracking-[0.12em] text-muted" for="message-status">Status</label>
            <select id="message-status" name="status" class="w-full border border-line bg-paper px-3 py-2 text-sm md:w-auto">
                <option value="">All</option>
                <option value="unread" @selected($statusFilter === 'unread')>Unread</option>
                <option value="read" @selected($statusFilter === 'read')>Read</option>
                <option value="replied" @selected($statusFilter === 'replied')>Replied</option>
                <option value="awaiting" @selected($statusFilter === 'awaiting')>Awaiting reply</option>
            </select>
        </div>
        <x-button type="submit" variant="secondary">Filter</x-button>
    </form>

    @if ($messages->isEmpty())
        <p class="border border-dashed border-line bg-paper px-6 py-12 text-center text-sm text-muted">No contact messages match this view.</p>
    @else
        <div class="overflow-x-auto border border-line bg-paper">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-line bg-canvas text-xs uppercase tracking-[0.12em] text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">From</th>
                        <th class="px-4 py-3 font-medium">Subject</th>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $message)
                        <tr class="border-b border-line last:border-0">
                            <td class="px-4 py-3">
                                <p @class(['font-medium' => ! $message->isRead()])>{{ $message->name }}</p>
                                <p class="text-xs text-muted">{{ $message->email }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $message->subject }}</td>
                            <td class="px-4 py-3 text-muted">{{ $message->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">
                                {{ $message->isRead() ? 'Read' : 'Unread' }}
                                @if ($message->hasReplies())
                                    · Replied
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a class="underline-offset-4 hover:underline" href="{{ route('admin.messages.show', $message) }}">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $messages->links() }}</div>
    @endif
</x-layouts.admin>
