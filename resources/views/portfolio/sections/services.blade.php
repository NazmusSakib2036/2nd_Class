<section id="services" class="py-20 lg:py-28 border-b border-[var(--border-subtle)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <x-public.section-heading
            eyebrow="Services"
            title="How I Help Teams &amp; Clients Build"
            subtitle="From initial database design and Laravel backends to polished frontend delivery and long-term performance optimization."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($services as $index => $service)
                <article class="surface-card-hover rounded-xl p-6 flex flex-col justify-between gap-5 reveal">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="w-11 h-11 rounded-lg border border-violet-500/25 bg-violet-500/10 flex items-center justify-center text-violet-500 dark:text-violet-400">
                                <x-icon :name="$service->icon" class="w-5 h-5" />
                            </span>
                            <span class="font-mono text-xs text-[var(--text-muted)]">
                                0{{ $index + 1 }}
                            </span>
                        </div>

                        <div class="space-y-2">
                            <h3 class="font-display text-lg font-semibold text-[var(--text-primary)]">
                                {{ $service->title }}
                            </h3>
                            <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                                {{ $service->short_description }}
                            </p>
                        </div>
                    </div>

                    @if(!empty($service->deliverables))
                        <ul class="pt-4 border-t border-[var(--border-subtle)] space-y-2">
                            @foreach($service->deliverables as $deliverable)
                                <li class="flex items-center gap-2 text-xs text-[var(--text-secondary)]">
                                    <x-icon name="check" class="w-3.5 h-3.5 text-cyan-500 dark:text-cyan-400 shrink-0" />
                                    <span>{{ $deliverable }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
