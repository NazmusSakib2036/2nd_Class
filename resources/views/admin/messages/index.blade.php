<x-layouts.admin title="Contact Messages Inbox">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.messages.index') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $filter === 'all' ? 'bg-blue-600 text-white' : 'surface-card text-[var(--text-secondary)]' }}">
                All ({{ $totalCount }})
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $filter === 'unread' ? 'bg-blue-600 text-white' : 'surface-card text-[var(--text-secondary)]' }}">
                Unread ({{ $unreadCount }})
            </a>
            <a href="{{ route('admin.messages.index', ['filter' => 'read']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $filter === 'read' ? 'bg-blue-600 text-white' : 'surface-card text-[var(--text-secondary)]' }}">
                Read
            </a>
        </div>
    </div>

    <div class="surface-card rounded-xl overflow-hidden">
        @if($messages->isEmpty())
            <div class="p-12 text-center space-y-2">
                <x-icon name="inbox" class="w-8 h-8 text-[var(--text-muted)] mx-auto" />
                <p class="font-display font-semibold text-sm">No messages in this view</p>
                <p class="text-xs text-[var(--text-muted)]">Inquiries submitted via the portfolio contact form will appear here.</p>
            </div>
        @else
            <div class="divide-y divide-[var(--border-subtle)]">
                @foreach($messages as $msg)
                    <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[var(--bg-elevated)]/40">
                        <a href="{{ route('admin.messages.show', $msg) }}" class="min-w-0 flex-1 space-y-1">
                            <div class="flex items-center gap-2">
                                @if(! $msg->is_read)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-blue-600 text-white">NEW</span>
                                @endif
                                <p class="font-semibold text-sm text-[var(--text-primary)] truncate">{{ $msg->subject }}</p>
                            </div>
                            <p class="text-xs text-[var(--text-secondary)]">
                                {{ $msg->name }} &lt;{{ $msg->email }}&gt; &bull; {{ $msg->created_at?->format('M j, Y g:i A') }}
                            </p>
                            <p class="text-xs text-[var(--text-muted)] line-clamp-1">{{ $msg->message }}</p>
                        </a>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="px-3 py-1.5 rounded-lg bg-blue-600/15 text-blue-400 text-xs font-medium">Open</a>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/10 text-rose-400 text-xs cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{ $messages->links() }}
</x-layouts.admin>
