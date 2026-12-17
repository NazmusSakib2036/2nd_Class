<x-layouts.admin title="Manage Projects">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-[var(--text-secondary)]">Create, update, feature, and upload screenshots for portfolio and client projects.</p>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">
            <x-icon name="plus" class="w-4 h-4" />
            <span>New Project</span>
        </a>
    </div>

    <div class="surface-card rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[var(--border-subtle)] text-xs font-mono uppercase text-[var(--text-muted)] bg-[var(--bg-elevated)]">
                        <th class="px-5 py-3.5">Project</th>
                        <th class="px-4 py-3.5">Category</th>
                        <th class="px-4 py-3.5">Tech Stack</th>
                        <th class="px-4 py-3.5">Media</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-subtle)]">
                    @foreach($projects as $project)
                        <tr class="hover:bg-[var(--bg-elevated)]/50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[var(--text-primary)]">{{ $project->title }}</p>
                                <p class="text-xs text-[var(--text-muted)] font-mono">/{{ $project->slug }}</p>
                            </td>
                            <td class="px-4 py-4 text-xs text-[var(--text-secondary)]">{{ $project->category }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach(array_slice($project->technologies ?? [], 0, 3) as $tech)
                                        <span class="px-2 py-0.5 rounded bg-[var(--bg-elevated)] text-[11px] font-mono text-[var(--text-secondary)]">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-4 text-xs text-[var(--text-secondary)]">
                                {{ $project->images_count }} screenshots
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5 text-[11px]">
                                    <span class="px-2 py-0.5 rounded {{ $project->is_published ? 'bg-emerald-500/15 text-emerald-400' : 'bg-slate-500/20 text-slate-400' }}">
                                        {{ $project->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                    @if($project->is_featured)
                                        <span class="px-2 py-0.5 rounded bg-blue-500/15 text-blue-400">Featured</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('projects.show', $project) }}" target="_blank" class="px-2.5 py-1.5 rounded surface-card text-xs hover:border-[var(--border-strong)]">View</a>
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="px-2.5 py-1.5 rounded bg-blue-600 text-white text-xs font-medium">Edit</a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete {{ $project->title }} permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded bg-rose-500/10 text-rose-400 text-xs cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
