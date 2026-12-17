<x-layouts.admin title="Skills &amp; Categories">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Create Forms -->
        <div class="lg:col-span-4 space-y-6">
            <form action="{{ route('admin.skills.store') }}" method="POST" class="surface-card rounded-xl p-5 space-y-4">
                @csrf
                <h2 class="font-display font-bold text-sm">Add New Skill</h2>

                <div class="space-y-1">
                    <label for="new-skill-cat" class="block text-xs text-[var(--text-secondary)]">Category</label>
                    <select id="new-skill-cat" name="skill_category_id" required class="field-input w-full rounded-lg px-3 py-2 text-sm">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1">
                    <label for="new-skill-name" class="block text-xs text-[var(--text-secondary)]">Skill Name</label>
                    <input type="text" id="new-skill-name" name="name" required placeholder="e.g. TypeScript" class="field-input w-full rounded-lg px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label for="new-skill-level" class="block text-xs text-[var(--text-secondary)]">Level Label</label>
                        <select id="new-skill-level" name="proficiency_level" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                            <option value="Core">Core</option>
                            <option value="Advanced" selected>Advanced</option>
                            <option value="Proficient">Proficient</option>
                            <option value="Intermediate">Intermediate</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label for="new-skill-tier" class="block text-xs text-[var(--text-secondary)]">Visual Tier (1-4)</label>
                        <input type="number" id="new-skill-tier" name="proficiency_tier" min="1" max="4" value="3" required class="field-input w-full rounded-lg px-3 py-2 text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label for="new-skill-icon" class="block text-xs text-[var(--text-secondary)]">Lucide Icon</label>
                        <input type="text" id="new-skill-icon" name="icon" value="code" class="field-input w-full rounded-lg px-3 py-2 text-xs font-mono">
                    </div>
                    <div class="space-y-1">
                        <label for="new-skill-order" class="block text-xs text-[var(--text-secondary)]">Sort Order</label>
                        <input type="number" id="new-skill-order" name="sort_order" min="0" value="0" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="new-skill-summary" class="block text-xs text-[var(--text-secondary)]">Short Summary</label>
                    <input type="text" id="new-skill-summary" name="summary" placeholder="Short context note" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>

                <label class="inline-flex items-center gap-2 text-xs cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Visible on public portfolio</span>
                </label>

                <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                    Add Skill
                </button>
            </form>

            <form action="{{ route('admin.skill-categories.store') }}" method="POST" class="surface-card rounded-xl p-5 space-y-4">
                @csrf
                <h2 class="font-display font-bold text-sm">Add Skill Category</h2>
                <div class="space-y-1">
                    <label for="new-cat-name" class="block text-xs text-[var(--text-secondary)]">Category Name</label>
                    <input type="text" id="new-cat-name" name="name" required placeholder="e.g. Cloud & DevOps" class="field-input w-full rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label for="new-cat-icon" class="block text-xs text-[var(--text-secondary)]">Lucide Icon</label>
                        <input type="text" id="new-cat-icon" name="icon" value="layers" required class="field-input w-full rounded-lg px-3 py-2 text-xs font-mono">
                    </div>
                    <div class="space-y-1">
                        <label for="new-cat-order" class="block text-xs text-[var(--text-secondary)]">Sort Order</label>
                        <input type="number" id="new-cat-order" name="sort_order" value="5" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                    </div>
                </div>
                <div class="space-y-1">
                    <label for="new-cat-desc" class="block text-xs text-[var(--text-secondary)]">Description</label>
                    <input type="text" id="new-cat-desc" name="description" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="w-full py-2.5 rounded-lg surface-card hover:border-[var(--border-strong)] text-xs font-semibold cursor-pointer">
                    Create Category
                </button>
            </form>
        </div>

        <!-- Existing Categories & Skills -->
        <div class="lg:col-span-8 space-y-6">
            @foreach($categories as $category)
                <section class="surface-card rounded-xl p-5 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[var(--border-subtle)]">
                        <form action="{{ route('admin.skill-categories.update', $category) }}" method="POST" class="flex flex-wrap items-center gap-2 flex-1">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $category->name }}" aria-label="Category name" class="field-input rounded-md px-2.5 py-1.5 text-sm font-semibold w-36">
                            <input type="text" name="icon" value="{{ $category->icon }}" aria-label="Category icon" class="field-input rounded-md px-2.5 py-1.5 text-xs font-mono w-28">
                            <input type="number" name="sort_order" value="{{ $category->sort_order }}" aria-label="Category sort order" class="field-input rounded-md px-2.5 py-1.5 text-xs w-16">
                            <label class="inline-flex items-center gap-1.5 text-xs">
                                <input type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                                <span>Active</span>
                            </label>
                            <button type="submit" class="px-3 py-1.5 rounded-md bg-blue-600/15 text-blue-400 text-xs font-medium cursor-pointer">Save</button>
                        </form>

                        <form action="{{ route('admin.skill-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete category and all its skills?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2.5 py-1.5 rounded-md text-xs text-rose-400 hover:bg-rose-500/10 cursor-pointer">Delete</button>
                        </form>
                    </div>

                    <div class="space-y-2.5">
                        @forelse($category->skills as $skill)
                            <div class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-3 flex flex-wrap items-center justify-between gap-2">
                                <form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="flex flex-wrap items-center gap-2 flex-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="skill_category_id" value="{{ $category->id }}">
                                    <input type="text" name="name" value="{{ $skill->name }}" class="field-input rounded px-2.5 py-1 text-xs font-medium w-36">
                                    <select name="proficiency_level" class="field-input rounded px-2 py-1 text-xs">
                                        @foreach(['Core', 'Advanced', 'Proficient', 'Intermediate'] as $lvl)
                                            <option value="{{ $lvl }}" @selected($skill->proficiency_level === $lvl)>{{ $lvl }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="proficiency_tier" min="1" max="4" value="{{ $skill->proficiency_tier }}" class="field-input rounded px-2 py-1 text-xs w-14" title="Tier 1-4">
                                    <input type="text" name="icon" value="{{ $skill->icon }}" class="field-input rounded px-2 py-1 text-xs font-mono w-24" title="Lucide icon">
                                    <input type="text" name="summary" value="{{ $skill->summary }}" placeholder="Summary" class="field-input rounded px-2 py-1 text-xs w-36">
                                    <input type="number" name="sort_order" value="{{ $skill->sort_order }}" class="field-input rounded px-2 py-1 text-xs w-14" title="Order">
                                    <label class="inline-flex items-center gap-1 text-[11px]">
                                        <input type="checkbox" name="is_active" value="1" @checked($skill->is_active)>
                                        <span>On</span>
                                    </label>
                                    <button type="submit" class="px-2.5 py-1 rounded bg-blue-600 text-white text-xs cursor-pointer">Update</button>
                                </form>

                                <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Delete skill?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 rounded text-xs text-rose-400 hover:bg-rose-500/10 cursor-pointer">Remove</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-xs text-[var(--text-muted)]">No skills in this category yet.</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
