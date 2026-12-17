<section id="skills" class="py-20 lg:py-28 border-b border-[var(--border-subtle)] bg-[var(--bg-surface)]/40">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <x-public.section-heading
                eyebrow="Technical Stack"
                title="Skills & Engineering Toolkit"
                subtitle="Organized across frontend craftsmanship, backend architecture, relational databases, and workflow tooling."
            />

            <div role="tablist" aria-label="Filter skills by category" class="flex flex-wrap gap-2 reveal">
                <button
                    type="button"
                    role="tab"
                    aria-selected="true"
                    data-skill-tab="all"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-[var(--accent-blue)] text-white border border-transparent transition-colors cursor-pointer"
                >
                    All Stack
                </button>
                @foreach($skillCategories as $category)
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-skill-tab="{{ $category->slug }}"
                        class="px-3.5 py-2 rounded-lg text-xs font-semibold surface-card text-[var(--text-secondary)] hover:text-[var(--text-primary)] transition-colors cursor-pointer"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="space-y-8">
            @foreach($skillCategories as $category)
                <div data-skill-panel="{{ $category->slug }}" class="space-y-4 reveal">
                    <div class="flex items-center justify-between gap-4 pb-2 border-b border-[var(--border-subtle)]">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-surface)] flex items-center justify-center text-cyan-500 dark:text-cyan-400">
                                <x-icon :name="$category->icon" class="w-4 h-4" />
                            </span>
                            <div>
                                <h3 class="font-display text-base font-semibold text-[var(--text-primary)]">
                                    {{ $category->name }}
                                </h3>
                                @if($category->description)
                                    <p class="text-xs text-[var(--text-muted)]">{{ $category->description }}</p>
                                @endif
                            </div>
                        </div>
                        <span class="text-xs font-mono text-[var(--text-muted)]">
                            {{ $category->activeSkills->count() }} tools
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        @foreach($category->activeSkills as $skill)
                            <div class="surface-card-hover rounded-xl p-4 flex flex-col justify-between gap-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-8 h-8 rounded-md bg-[var(--bg-elevated)] border border-[var(--border-subtle)] flex items-center justify-center text-blue-500 dark:text-blue-400 shrink-0">
                                            <x-icon :name="$skill->icon ?: 'code'" class="w-4 h-4" />
                                        </span>
                                        <div class="min-w-0">
                                            <h4 class="font-medium text-sm text-[var(--text-primary)] truncate">
                                                {{ $skill->name }}
                                            </h4>
                                            @if($skill->summary)
                                                <p class="text-xs text-[var(--text-muted)] truncate">{{ $skill->summary }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-3 pt-1">
                                    <span class="text-[11px] font-mono text-[var(--text-secondary)]">
                                        {{ $skill->proficiency_level }}
                                    </span>
                                    <div class="flex items-center gap-1" aria-label="Proficiency level: {{ $skill->proficiency_level }}">
                                        @for($tier = 1; $tier <= 4; $tier++)
                                            <span class="h-1.5 w-4 rounded-sm {{ $tier <= $skill->proficiency_tier ? 'bg-blue-500' : 'bg-[var(--bg-elevated)] border border-[var(--border-subtle)]' }}"></span>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
