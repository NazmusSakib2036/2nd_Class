@php
    $isEdit = $project->exists;
    $action = $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store');
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Project: '.$project->title : 'Create Project'">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-1.5 text-xs font-mono text-[var(--text-muted)] hover:text-[var(--text-primary)]">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>Back to Projects</span>
        </a>
        @if($isEdit)
            <a href="{{ route('projects.show', $project) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-blue-500 hover:underline">
                <span>Preview Public Page</span>
                <x-icon name="external-link" class="w-3.5 h-3.5" />
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="lg:col-span-8 surface-card rounded-xl p-6 space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="proj-title" class="block text-xs font-medium text-[var(--text-secondary)]">Project Title</label>
                    <input type="text" id="proj-title" name="title" value="{{ old('title', $project->title) }}" required class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="proj-slug" class="block text-xs font-medium text-[var(--text-secondary)]">URL Slug (optional)</label>
                    <input type="text" id="proj-slug" name="slug" value="{{ old('slug', $project->slug) }}" placeholder="auto-generated-from-title" class="field-input w-full rounded-lg px-3.5 py-2.5 font-mono text-xs">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="proj-tagline" class="block text-xs font-medium text-[var(--text-secondary)]">Tagline</label>
                <input type="text" id="proj-tagline" name="tagline" value="{{ old('tagline', $project->tagline) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
            </div>

            <div class="space-y-1.5">
                <label for="proj-desc" class="block text-xs font-medium text-[var(--text-secondary)]">Full Description</label>
                <textarea id="proj-desc" name="description" rows="4" required class="field-input w-full rounded-lg px-3.5 py-2.5">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label for="proj-category" class="block text-xs font-medium text-[var(--text-secondary)]">Category</label>
                    <input type="text" id="proj-category" name="category" value="{{ old('category', $project->category ?: 'Full-Stack') }}" required class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="proj-role" class="block text-xs font-medium text-[var(--text-secondary)]">Role / Client</label>
                    <input type="text" id="proj-role" name="client_or_role" value="{{ old('client_or_role', $project->client_or_role) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="proj-year" class="block text-xs font-medium text-[var(--text-secondary)]">Year</label>
                    <input type="text" id="proj-year" name="completed_year" value="{{ old('completed_year', $project->completed_year) }}" placeholder="2025" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="proj-tech" class="block text-xs font-medium text-[var(--text-secondary)]">Technologies (comma or line separated)</label>
                <input type="text" id="proj-tech" name="technologies_text" value="{{ old('technologies_text', implode(', ', $project->technologies ?? [])) }}" placeholder="Laravel, PHP, MySQL, Tailwind CSS" class="field-input w-full rounded-lg px-3.5 py-2.5 font-mono text-xs">
            </div>

            <div class="space-y-1.5">
                <label for="proj-highlights" class="block text-xs font-medium text-[var(--text-secondary)]">Key Architectural Highlights (one per line)</label>
                <textarea id="proj-highlights" name="highlights_text" rows="3" class="field-input w-full rounded-lg px-3.5 py-2.5">{{ old('highlights_text', implode("\n", $project->highlights ?? [])) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="proj-github" class="block text-xs font-medium text-[var(--text-secondary)]">GitHub URL</label>
                    <input type="url" id="proj-github" name="github_url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/..." class="field-input w-full rounded-lg px-3.5 py-2.5 text-xs">
                </div>
                <div class="space-y-1.5">
                    <label for="proj-live" class="block text-xs font-medium text-[var(--text-secondary)]">Live Demo URL</label>
                    <input type="url" id="proj-live" name="live_url" value="{{ old('live_url', $project->live_url) }}" placeholder="https://..." class="field-input w-full rounded-lg px-3.5 py-2.5 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center pt-1">
                <div class="space-y-1">
                    <label for="proj-order" class="block text-xs font-medium text-[var(--text-secondary)]">Sort Order</label>
                    <input type="number" id="proj-order" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <label class="inline-flex items-center gap-2 text-xs pt-5 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
                    <span>Featured Project</span>
                </label>
                <label class="inline-flex items-center gap-2 text-xs pt-5 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published ?? true))>
                    <span>Published</span>
                </label>
            </div>

            <div class="border-t border-[var(--border-subtle)] pt-4 space-y-3">
                <label for="proj-thumb" class="block text-xs font-medium text-[var(--text-secondary)]">Cover Thumbnail (optional)</label>
                @if($project->thumbnail_path)
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('storage/'.$project->thumbnail_path) }}" alt="Thumbnail" class="w-24 h-16 rounded object-cover border border-[var(--border-subtle)]">
                        <label class="inline-flex items-center gap-2 text-xs text-rose-400 cursor-pointer">
                            <input type="checkbox" name="remove_thumbnail" value="1">
                            <span>Remove thumbnail</span>
                        </label>
                    </div>
                @endif
                <input type="file" id="proj-thumb" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="text-xs text-[var(--text-secondary)]">

                @if(! $isEdit)
                    <div class="pt-2">
                        <label for="proj-screens" class="block text-xs font-medium text-[var(--text-secondary)] mb-1">Initial Screenshots (multiple allowed)</label>
                        <input type="file" id="proj-screens" name="screenshots[]" multiple accept="image/jpeg,image/png,image/webp" class="text-xs text-[var(--text-secondary)]">
                    </div>
                @endif
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold cursor-pointer">
                    {{ $isEdit ? 'Save Project Changes' : 'Create Project' }}
                </button>
            </div>
        </form>

        <!-- Project Gallery / Screenshots Manager -->
        <aside class="lg:col-span-4 space-y-5">
            <div class="surface-card rounded-xl p-5 space-y-4">
                <h2 class="font-display font-bold text-sm">Project Screenshots</h2>

                @if($isEdit)
                    <form action="{{ route('admin.projects.images.upload', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-3 pb-4 border-b border-[var(--border-subtle)]">
                        @csrf
                        <div>
                            <label for="gallery-files" class="block text-xs text-[var(--text-secondary)] mb-1">Upload Screenshots</label>
                            <input type="file" id="gallery-files" name="screenshots[]" multiple required accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-[var(--text-secondary)]">
                        </div>
                        <div>
                            <label for="gallery-caption" class="block text-xs text-[var(--text-secondary)] mb-1">Caption (optional)</label>
                            <input type="text" id="gallery-caption" name="caption" class="field-input w-full rounded-lg px-3 py-1.5 text-xs">
                        </div>
                        <button type="submit" class="w-full py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                            Upload Screenshots
                        </button>
                    </form>

                    @if($project->images->isEmpty())
                        <p class="text-xs text-[var(--text-muted)]">No gallery screenshots uploaded yet.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($project->images as $img)
                                <div class="rounded-lg border border-[var(--border-subtle)] overflow-hidden bg-[var(--bg-elevated)]">
                                    <img src="{{ $img->image_url }}" alt="Screenshot" class="w-full aspect-[16/10] object-cover">
                                    <div class="p-2.5 flex items-center justify-between gap-2">
                                        @if($img->is_primary)
                                            <span class="text-[11px] font-mono text-emerald-400">Primary</span>
                                        @else
                                            <form action="{{ route('admin.projects.images.primary', [$project, $img]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-[11px] text-blue-400 hover:underline cursor-pointer">Set Primary</button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.projects.images.destroy', [$project, $img]) }}" method="POST" onsubmit="return confirm('Delete screenshot?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[11px] text-rose-400 hover:underline cursor-pointer">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="text-xs text-[var(--text-muted)]">Save the project first or attach initial screenshots using the form on the left.</p>
                @endif
            </div>
        </aside>
    </div>
</x-layouts.admin>
