<section id="achievements" class="py-20 lg:py-28 border-b border-[var(--border-subtle)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <x-public.section-heading
            eyebrow="Beyond Code"
            title="Achievements &amp; Activities"
            subtitle="University leadership, technical initiatives, developer community engagement, and milestones."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($achievements as $achievement)
                <article class="surface-card-hover rounded-xl p-6 flex flex-col justify-between gap-4 reveal">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[11px] font-mono text-cyan-500 dark:text-cyan-400">
                                {{ $achievement->category }}
                            </span>
                            @if($achievement->date_label)
                                <span class="text-xs font-mono text-[var(--text-muted)]">{{ $achievement->date_label }}</span>
                            @endif
                        </div>

                        <div class="flex items-start gap-3 pt-1">
                            <span class="w-9 h-9 rounded-lg border border-blue-500/25 bg-blue-500/10 flex items-center justify-center text-blue-500 dark:text-blue-400 shrink-0 mt-0.5">
                                <x-icon :name="$achievement->icon ?: 'award'" class="w-4 h-4" />
                            </span>
                            <div>
                                <h3 class="font-display text-base font-semibold text-[var(--text-primary)]">
                                    {{ $achievement->title }}
                                </h3>
                                @if($achievement->issuer_or_org)
                                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ $achievement->issuer_or_org }}</p>
                                @endif
                            </div>
                        </div>

                        <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                            {{ $achievement->description }}
                        </p>
                    </div>

                    @if($achievement->credential_url)
                        <div class="pt-3 border-t border-[var(--border-subtle)]">
                            <a href="{{ $achievement->credential_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-500 hover:text-blue-400">
                                <span>View Credential</span>
                                <x-icon name="external-link" class="w-3.5 h-3.5" />
                            </a>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
