@php
    $highlights = $profile?->about_highlights ?? [];
    $bioParagraphs = preg_split('/\R{2,}/', trim($profile?->about_bio ?? '')) ?: [];
@endphp

<section id="about" class="py-20 lg:py-28 border-b border-[var(--border-subtle)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-6 space-y-6">
                <x-public.section-heading
                    eyebrow="About Me"
                    :title="$profile?->about_title ?: 'Passionate Full-Stack Web Developer & CSE Student'"
                />

                <div class="space-y-4 text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed reveal">
                    @foreach($bioParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 reveal">
                    <div class="surface-card rounded-lg px-4 py-3 flex items-center gap-3">
                        <x-icon name="graduation-cap" class="w-4 h-4 text-blue-500 shrink-0" />
                        <div class="min-w-0">
                            <p class="text-xs text-[var(--text-muted)]">Academic Track</p>
                            <p class="text-sm font-medium text-[var(--text-primary)] truncate">B.Sc. in CSE (NUB)</p>
                        </div>
                    </div>
                    <div class="surface-card rounded-lg px-4 py-3 flex items-center gap-3">
                        <x-icon name="code-2" class="w-4 h-4 text-violet-500 shrink-0" />
                        <div class="min-w-0">
                            <p class="text-xs text-[var(--text-muted)]">Core Focus</p>
                            <p class="text-sm font-medium text-[var(--text-primary)] truncate">Laravel, React &amp; MySQL</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($highlights as $item)
                    <div class="surface-card-hover rounded-xl p-5 space-y-3 reveal">
                        <div class="w-10 h-10 rounded-lg border border-blue-500/25 bg-blue-500/10 flex items-center justify-center text-blue-500 dark:text-blue-400">
                            <x-icon :name="$item['icon'] ?? 'layers'" class="w-5 h-5" />
                        </div>
                        <h3 class="font-display text-base font-semibold text-[var(--text-primary)]">
                            {{ $item['title'] ?? '' }}
                        </h3>
                        <p class="text-sm text-[var(--text-secondary)] leading-relaxed">
                            {{ $item['description'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
