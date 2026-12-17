<section id="experience" class="py-20 lg:py-28 border-b border-[var(--border-subtle)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <x-public.section-heading
            eyebrow="Career"
            title="Professional Experience"
            subtitle="Leading technical architecture, backend systems, and end-to-end product execution."
        />

        <div class="relative pl-6 sm:pl-8 space-y-8 before:content-[''] before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-px before:bg-[var(--border-strong)]">
            @foreach($experiences as $experience)
                <article class="relative reveal">
                    <span class="absolute -left-6 sm:-left-8 top-1.5 w-6 h-6 rounded-full border-2 border-blue-500 bg-[var(--bg-canvas)] flex items-center justify-center">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    </span>

                    <div class="surface-card rounded-xl p-6 sm:p-7 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div class="space-y-1">
                                <h3 class="font-display text-lg sm:text-xl font-bold text-[var(--text-primary)]">
                                    {{ $experience->role_title }}
                                </h3>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-[var(--text-secondary)]">
                                    @if($experience->organization_url)
                                        <a href="{{ $experience->organization_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-blue-500 dark:text-blue-400 hover:underline">
                                            {{ $experience->organization }}
                                        </a>
                                    @else
                                        <span class="font-medium text-blue-500 dark:text-blue-400">{{ $experience->organization }}</span>
                                    @endif

                                    @if($experience->employment_type)
                                        <span class="text-[var(--text-muted)]">&bull;</span>
                                        <span>{{ $experience->employment_type }}</span>
                                    @endif

                                    @if($experience->location)
                                        <span class="text-[var(--text-muted)]">&bull;</span>
                                        <span class="inline-flex items-center gap-1 text-xs text-[var(--text-muted)]">
                                            <x-icon name="map-pin" class="w-3.5 h-3.5" />
                                            {{ $experience->location }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md border border-blue-500/25 bg-blue-500/10 font-mono text-xs font-medium text-blue-500 dark:text-blue-400 shrink-0">
                                <x-icon name="calendar" class="w-3.5 h-3.5" />
                                {{ $experience->start_date }} &ndash; {{ $experience->end_date ?: ($experience->is_current ? 'Present' : '') }}
                            </span>
                        </div>

                        @if($experience->summary)
                            <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed">
                                {{ $experience->summary }}
                            </p>
                        @endif

                        @if(!empty($experience->responsibilities))
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-2.5 pt-2 border-t border-[var(--border-subtle)]">
                                @foreach($experience->responsibilities as $item)
                                    <li class="flex items-start gap-2.5 text-sm text-[var(--text-secondary)]">
                                        <x-icon name="chevron-right" class="w-4 h-4 text-cyan-500 dark:text-cyan-400 shrink-0 mt-0.5" />
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
