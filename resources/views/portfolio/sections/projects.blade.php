<section id="projects" class="py-20 lg:py-28 border-b border-[var(--border-subtle)] bg-[var(--bg-surface)]/40">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <x-public.section-heading
                eyebrow="Selected Work"
                title="Featured Projects"
                subtitle="Production platforms, AI explorations, security utilities, and custom web applications built for real users."
            />

            <a
                href="{{ route('projects.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg surface-card hover:border-[var(--border-strong)] text-xs font-semibold text-[var(--text-primary)] shrink-0 self-start sm:self-auto reveal"
            >
                <span>View All Projects</span>
                <x-icon name="arrow-up-right" class="w-4 h-4 text-blue-500" />
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($featuredProjects as $project)
                <x-public.project-card :project="$project" />
            @endforeach
        </div>

        @if($otherProjects->isNotEmpty())
            <div class="pt-6 space-y-6 reveal">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="font-display text-xl font-bold text-[var(--text-primary)]">
                            Other Client Projects
                        </h3>
                        <p class="text-sm text-[var(--text-secondary)]">
                            Custom websites and business platforms delivered for clients across diverse industries.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($otherProjects as $clientProject)
                        <article class="surface-card-hover rounded-xl p-5 flex flex-col justify-between gap-4">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-mono text-cyan-500 dark:text-cyan-400">
                                        {{ $clientProject->client_or_role ?: 'Client Project' }}
                                    </span>
                                    @if($clientProject->completed_year)
                                        <span class="text-[11px] font-mono text-[var(--text-muted)]">{{ $clientProject->completed_year }}</span>
                                    @endif
                                </div>
                                <h4 class="font-display text-base font-semibold text-[var(--text-primary)]">
                                    <a href="{{ route('projects.show', $clientProject) }}" class="hover:text-blue-500 dark:hover:text-blue-400 transition-colors">
                                        {{ $clientProject->title }}
                                    </a>
                                </h4>
                                <p class="text-xs sm:text-sm text-[var(--text-secondary)] leading-relaxed line-clamp-3">
                                    {{ $clientProject->description }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-[var(--border-subtle)] flex items-center justify-between gap-2">
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach(array_slice($clientProject->technologies ?? [], 0, 3) as $tech)
                                        <span class="px-2 py-0.5 text-[10px] font-mono rounded bg-[var(--bg-elevated)] text-[var(--text-secondary)]">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                                <a href="{{ route('projects.show', $clientProject) }}" aria-label="View {{ $clientProject->title }}" class="text-xs font-semibold text-blue-500 hover:text-blue-400 inline-flex items-center gap-1 shrink-0">
                                    <span>View</span>
                                    <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
