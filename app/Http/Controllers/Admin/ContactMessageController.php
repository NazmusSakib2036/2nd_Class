<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->string('filter')->value();

        $messages = ContactMessage::query()
            ->when($filter === 'unread', fn ($q) => $q->where('is_read', false))
            ->when($filter === 'read', fn ($q) => $q->where('is_read', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'filter' => $filter ?: 'all',
            'unreadCount' => ContactMessage::query()->unread()->count(),
            'totalCount' => ContactMessage::query()->count(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return view('admin.messages.show', [
            'message' => $message,
        ]);
    }

    public function markAsRead(ContactMessage $message): RedirectResponse
    {
        $message->update([
            'is_read' => true,
            'read_at' => $message->read_at ?? now(),
        ]);

        return back()->with('status', 'Message marked as read.');
    }

    public function markAsUnread(ContactMessage $message): RedirectResponse
    {
        $message->update([
            'is_read' => false,
            'read_at' => null,
        ]);

        return back()->with('status', 'Message marked as unread.');
    }

    public function updateNotes(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:2000'],
            'mark_replied' => ['nullable', 'boolean'],
        ]);

        $message->update([
            'admin_notes' => $validated['admin_notes'] ?? null,
            'replied_at' => $request->boolean('mark_replied') ? ($message->replied_at ?? now()) : $message->replied_at,
        ]);

        return redirect()->route('admin.messages.show', $message)->with('status', 'Message notes saved.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message deleted.');
    }
}
