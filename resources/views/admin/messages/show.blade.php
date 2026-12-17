<x-layouts.admin :title="'Message: '.$message->subject">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-1.5 text-xs font-mono text-[var(--text-muted)] hover:text-[var(--text-primary)]">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>Back to Inbox</span>
        </a>

        <div class="flex items-center gap-2">
            @if($message->is_read)
                <form action="{{ route('admin.messages.unread', $message) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3 py-1.5 rounded-lg surface-card text-xs cursor-pointer">Mark Unread</button>
                </form>
            @else
                <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3 py-1.5 rounded-lg surface-card text-xs cursor-pointer">Mark Read</button>
                </form>
            @endif
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/10 text-rose-400 text-xs cursor-pointer">Delete</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <article class="lg:col-span-8 surface-card rounded-xl p-6 space-y-5">
            <div class="border-b border-[var(--border-subtle)] pb-4 space-y-1">
                <h2 class="font-display text-xl font-bold">{{ $message->subject }}</h2>
                <p class="text-sm text-[var(--text-secondary)]">
                    From <strong class="text-[var(--text-primary)]">{{ $message->name }}</strong>
                    (<a href="mailto:{{ $message->email }}" class="text-blue-400 hover:underline">{{ $message->email }}</a>)
                </p>
                <p class="text-xs font-mono text-[var(--text-muted)]">
                    Received {{ $message->created_at?->format('M j, Y \a\t g:i A') }}
                    @if($message->ip_address)
                        &bull; IP: {{ $message->ip_address }}
                    @endif
                </p>
            </div>

            <div class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-5 text-sm leading-relaxed whitespace-pre-line">
                {{ $message->message }}
            </div>

            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">
                <x-icon name="reply" class="w-4 h-4" />
                <span>Reply via Email Client</span>
            </a>
        </article>

        <aside class="lg:col-span-4 surface-card rounded-xl p-5 space-y-4">
            <h3 class="font-display font-semibold text-sm">Admin Notes</h3>
            <form action="{{ route('admin.messages.notes', $message) }}" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <textarea name="admin_notes" rows="4" placeholder="Internal follow-up notes..." class="field-input w-full rounded-lg px-3 py-2 text-xs">{{ old('admin_notes', $message->admin_notes) }}</textarea>
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox" name="mark_replied" value="1" @checked($message->replied_at !== null)>
                    <span>Mark as replied {{ $message->replied_at ? '('.$message->replied_at->format('M j').')' : '' }}</span>
                </label>
                <button type="submit" class="w-full py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Save Notes</button>
            </form>
        </aside>
    </div>
</x-layouts.admin>
