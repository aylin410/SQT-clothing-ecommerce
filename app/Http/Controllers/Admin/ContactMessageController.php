<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreContactMessageReplyRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $messages = ContactMessage::query()
            ->withCount('replies')
            ->latest()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('subject', 'like', '%'.$search.'%');
                });
            })
            ->when($status === 'unread', fn ($query) => $query->whereNull('read_at'))
            ->when($status === 'read', fn ($query) => $query->whereNotNull('read_at'))
            ->when($status === 'replied', fn ($query) => $query->has('replies'))
            ->when($status === 'awaiting', fn ($query) => $query->doesntHave('replies'))
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'search' => $search,
            'statusFilter' => $status,
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        $message->load(['replies.author']);

        return view('admin.messages.show', [
            'message' => $message->fresh(['replies.author']),
        ]);
    }

    public function reply(StoreContactMessageReplyRequest $request, ContactMessage $message): RedirectResponse
    {
        $message->replies()->create([
            'user_id' => $request->user('admin')->id,
            'body' => $request->validated('body'),
        ]);

        if ($message->read_at === null) {
            $message->update(['read_at' => now()]);
        }

        return redirect()
            ->route('admin.messages.show', $message)
            ->with('status', 'Reply saved in the admin panel. It was not emailed because outbound mail is not configured.');
    }

    public function markRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['read_at' => now()]);

        return back()->with('status', 'Message marked as read.');
    }

    public function markUnread(ContactMessage $message): RedirectResponse
    {
        $message->update(['read_at' => null]);

        return back()->with('status', 'Message marked as unread.');
    }
}
