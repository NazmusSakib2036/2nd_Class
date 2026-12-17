<section id="education" class="py-20 lg:py-28 border-b border-[var(--border-subtle)] bg-[var(--bg-surface)]/40">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <x-public.section-heading
            eyebrow="Academic Background"
            title="Education"
            subtitle="Building strong computer science foundations alongside real-world software engineering."
        />

        <div class="grid grid-cols-1 gap-6">
            @foreach($educations as $education)
                <article class="surface-card rounded-xl p-6 sm:p-8 reveal">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <div class="space-y-3 max-w-3xl">
                            <div class="inline-flex items-center gap-2 text-xs font-mono text-cyan-500 dark:text-cyan-400">
                                <x-icon name="graduation-cap" class="w-4 h-4" />
                                <span>{{ $education->period_label }}</span>
                                @if($education->location)
                                    <span class="text-[var(--text-muted)]">&bull;</span>
                                    <span class="text-[var(--text-muted)]">{{ $education->location }}</span>
                                @endif
                            </div>

                            <h3 class="font-display text-xl sm:text-2xl font-bold text-[var(--text-primary)]">
                                {{ $education->degree }}
                            </h3>

                            <p class="text-base font-medium text-blue-500 dark:text-blue-400">
                                {{ $education->institution }}
                            </p>

                            @if($education->description)
                                <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed">
                                    {{ $education->description }}
                                </p>
                            @endif

                            @if(!empty($education->coursework))
                                <div class="flex flex-wrap gap-2 pt-2">
                                    @foreach($education->coursework as $course)
                                        <span class="px-2.5 py-1 rounded-md border border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-xs text-[var(--text-secondary)]">
                                            {{ $course }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @if($education->cgpa)
                            <div class="lg:text-right shrink-0">
                                <div class="inline-flex lg:flex flex-col items-start lg:items-end gap-1 rounded-xl border border-blue-500/30 bg-blue-500/10 px-5 py-4">
                                    <span class="text-[11px] font-mono uppercase tracking-wider text-blue-400">Current Standing</span>
                                    <span class="font-display text-2xl font-extrabold text-[var(--text-primary)]">
                                        CGPA {{ $education->cgpa }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
