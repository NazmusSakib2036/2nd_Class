<x-layouts.admin title="Dashboard Analytics">
    <!-- Top Analytics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="surface-card rounded-xl p-5 space-y-2">
            <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
                <span>Projects</span>
                <x-icon name="folder-git-2" class="w-4 h-4 text-blue-500" />
            </div>
            <p class="font-display text-2xl font-bold">{{ $stats['projects_total'] }}</p>
            <p class="text-xs text-[var(--text-secondary)]">
                {{ $stats['projects_published'] }} published &bull; {{ $stats['projects_featured'] }} featured
            </p>
        </div>

        <div class="surface-card rounded-xl p-5 space-y-2">
            <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
                <span>Technical Skills</span>
                <x-icon name="cpu" class="w-4 h-4 text-cyan-500" />
            </div>
            <p class="font-display text-2xl font-bold">{{ $stats['skills_total'] }}</p>
            <p class="text-xs text-[var(--text-secondary)]">
                Across {{ $stats['skill_categories'] }} categories
            </p>
        </div>

        <div class="surface-card rounded-xl p-5 space-y-2">
            <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
                <span>Services &amp; Milestones</span>
                <x-icon name="briefcase" class="w-4 h-4 text-violet-500" />
            </div>
            <p class="font-display text-2xl font-bold">{{ $stats['services_total'] + $stats['achievements_total'] }}</p>
            <p class="text-xs text-[var(--text-secondary)]">
                {{ $stats['services_total'] }} services &bull; {{ $stats['achievements_total'] }} achievements
            </p>
        </div>

        <a href="{{ route('admin.messages.index') }}" class="surface-card-hover rounded-xl p-5 space-y-2 block">
            <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
                <span>Contact Inquiries</span>
                <x-icon name="inbox" class="w-4 h-4 text-emerald-500" />
            </div>
            <p class="font-display text-2xl font-bold">{{ $stats['messages_total'] }}</p>
            <p class="text-xs {{ $stats['messages_unread'] > 0 ? 'text-blue-400 font-medium' : 'text-[var(--text-secondary)]' }}">
                {{ $stats['messages_unread'] }} unread messages
            </p>
        </a>
    </div>

    <!-- Quick Actions -->
    <div class="surface-card rounded-xl p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-display font-semibold text-base">Quick Actions</h2>
            <p class="text-xs text-[var(--text-secondary)]">Update portfolio content, upload screenshots, or review SEO &amp; theme settings.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">
                <x-icon name="plus" class="w-3.5 h-3.5" />
                <span>Add Project</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg surface-card hover:border-[var(--border-strong)] text-xs font-medium">
                <x-icon name="file-text" class="w-3.5 h-3.5" />
                <span>Profile &amp; CV</span>
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg surface-card hover:border-[var(--border-strong)] text-xs font-medium">
                <x-icon name="settings" class="w-3.5 h-3.5" />
                <span>SEO &amp; Theme ({{ ucfirst($settings?->default_theme ?? 'dark') }})</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Recent Messages -->
        <section class="lg:col-span-7 surface-card rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-[var(--border-subtle)] flex items-center justify-between">
                <h2 class="font-display font-semibold text-sm">Recent Contact Messages</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs text-blue-500 hover:underline">View all</a>
            </div>
            @if($recentMessages->isEmpty())
                <div class="p-8 text-center text-xs text-[var(--text-muted)]">No contact messages received yet.</div>
            @else
                <div class="divide-y divide-[var(--border-subtle)]">
                    @foreach($recentMessages as $msg)
                        <a href="{{ route('admin.messages.show', $msg) }}" class="flex items-start justify-between gap-4 px-5 py-3.5 hover:bg-[var(--bg-elevated)] transition-colors">
                            <div class="min-w-0 space-y-0.5">
                                <div class="flex items-center gap-2">
                                    @if(! $msg->is_read)
                                        <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0" title="Unread"></span>
                                    @endif
                                    <p class="text-sm font-medium truncate">{{ $msg->subject }}</p>
                                </div>
                                <p class="text-xs text-[var(--text-secondary)] truncate">
                                    {{ $msg->name }} &lt;{{ $msg->email }}&gt;
                                </p>
                            </div>
                            <span class="text-[11px] font-mono text-[var(--text-muted)] shrink-0">
                                {{ $msg->created_at?->diffForHumans() }}
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Recent Projects -->
        <section class="lg:col-span-5 surface-card rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-[var(--border-subtle)] flex items-center justify-between">
                <h2 class="font-display font-semibold text-sm">Recent Projects</h2>
                <a href="{{ route('admin.projects.index') }}" class="text-xs text-blue-500 hover:underline">Manage</a>
            </div>
            <div class="divide-y divide-[var(--border-subtle)]">
                @foreach($recentProjects as $proj)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-medium truncate">{{ $proj->title }}</p>
                            <p class="text-xs text-[var(--text-muted)] truncate">{{ $proj->category }}</p>
                        </div>
                        <a href="{{ route('admin.projects.edit', $proj) }}" class="px-2.5 py-1 rounded-md surface-card text-xs hover:border-[var(--border-strong)] shrink-0">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.admin>
