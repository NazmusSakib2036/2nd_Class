@php
    $typingPhrases = $profile?->typing_phrases ?? [
        'Full-Stack Web Developer',
        'Laravel & PHP Architect',
        'React & Next.js Builder',
        'CSE Student & Problem Solver',
    ];
    $firstPhrase = $typingPhrases[0] ?? 'Full-Stack Web Developer';
@endphp

<section id="home" class="relative overflow-hidden border-b border-[var(--border-subtle)]">
    <div class="absolute inset-0 bg-grid-pattern pointer-events-none"></div>
    <div class="absolute -top-32 right-0 w-[34rem] h-[34rem] rounded-full bg-blue-600/10 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 -left-24 w-[26rem] h-[26rem] rounded-full bg-violet-600/10 blur-3xl pointer-events-none"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                @if($profile?->is_available && $profile?->availability_status)
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-xs font-medium text-[var(--text-secondary)]">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span>{{ $profile->availability_status }}</span>
                    </div>
                @endif

                <div class="space-y-3">
                    <p class="font-mono text-xs sm:text-sm uppercase tracking-widest text-cyan-500 dark:text-cyan-400">
                        {{ $profile?->hero_greeting ?? "Hi, I'm" }}
                    </p>
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.5rem] font-extrabold tracking-tight text-[var(--text-primary)] leading-[1.08]">
                        {{ $profile?->full_name ?? 'Nazmus Sakib' }}
                    </h1>
                    <p class="text-base sm:text-lg font-medium text-[var(--text-primary)]/90">
                        {{ $profile?->headline ?? 'Full-Stack Web Developer | Laravel & Modern Web Technologies' }}
                    </p>
                </div>

                <div class="flex items-center gap-2 font-mono text-sm sm:text-base text-blue-500 dark:text-blue-400 min-h-[1.75rem]">
                    <span class="text-[var(--text-muted)]">&gt;</span>
                    <span data-typing-phrases='@json($typingPhrases)'>{{ $firstPhrase }}</span><span class="typing-cursor" aria-hidden="true"></span>
                </div>

                <p class="text-base sm:text-lg text-[var(--text-secondary)] leading-relaxed max-w-2xl">
                    {{ $profile?->hero_intro ?? 'I build modern, scalable, and user-focused web applications by transforming ideas into practical digital solutions.' }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a
                        href="#projects"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold transition-colors shadow-sm shadow-blue-600/20"
                    >
                        <span>View My Projects</span>
                        <x-icon name="arrow-down-right" class="w-4 h-4" />
                    </a>

                    @if($profile?->has_cv)
                        <a
                            href="{{ route('cv.download') }}"
                            class="inline-flex items-center gap-2 px-5 py-3 rounded-lg surface-card hover:border-[var(--border-strong)] text-sm font-semibold text-[var(--text-primary)] transition-colors"
                        >
                            <x-icon name="download" class="w-4 h-4 text-cyan-500 dark:text-cyan-400" />
                            <span>Download CV</span>
                        </a>
                    @endif

                    <a
                        href="#contact"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-[var(--border-subtle)] hover:border-[var(--border-strong)] text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)] transition-colors"
                    >
                        <x-icon name="mail" class="w-4 h-4" />
                        <span>Contact Me</span>
                    </a>
                </div>

                @if($heroSocialLinks->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-3 pt-3">
                        <span class="text-xs font-mono uppercase tracking-wider text-[var(--text-muted)]">Profiles</span>
                        <span class="w-4 h-px bg-[var(--border-strong)]"></span>
                        @foreach($heroSocialLinks as $social)
                            <a
                                href="{{ $social->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:border-blue-500/40 transition-colors"
                            >
                                <x-icon :name="$social->icon" class="w-3.5 h-3.5 text-blue-500 dark:text-blue-400" />
                                <span>{{ $social->platform }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5">
                <div class="surface-card rounded-xl p-5 sm:p-6 relative overflow-hidden">
                    <div class="flex items-center justify-between pb-4 mb-5 border-b border-[var(--border-subtle)]">
                        <div class="flex items-center gap-2 text-xs font-mono text-[var(--text-muted)]">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span>developer.profile</span>
                        </div>
                        @if($profile?->location)
                            <span class="inline-flex items-center gap-1.5 text-xs text-[var(--text-secondary)]">
                                <x-icon name="map-pin" class="w-3.5 h-3.5 text-cyan-500 dark:text-cyan-400" />
                                {{ $profile->location }}
                            </span>
                        @endif
                    </div>

                    <div class="relative aspect-[4/4] max-h-[340px] w-full rounded-lg overflow-hidden border border-[var(--border-subtle)] bg-[var(--bg-elevated)] mb-5">
                        @if($profile?->profile_image_url)
                            <img
                                src="{{ $profile->profile_image_url }}"
                                alt="{{ $profile->full_name }} portrait"
                                fetchpriority="high"
                                class="w-full h-full object-cover object-top"
                            >
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-[#0f172a] via-[#111827] to-[#090d16] relative">
                                <div class="absolute inset-0 bg-grid-pattern opacity-40"></div>
                                <div class="relative w-24 h-24 rounded-2xl border border-blue-500/40 bg-blue-500/10 flex items-center justify-center mb-4 shadow-lg shadow-blue-950/50">
                                    <span class="font-display text-3xl font-extrabold tracking-tight text-white">
                                        {{ $profile?->initials ?: 'NS' }}
                                    </span>
                                </div>
                                <p class="relative font-display font-semibold text-base text-white">
                                    {{ $profile?->full_name ?? 'Nazmus Sakib' }}
                                </p>
                                <p class="relative text-xs font-mono text-cyan-400 mt-1">
                                    Full-Stack Engineer &bull; B.Sc. CSE
                                </p>
                                <p class="relative text-[11px] text-slate-400 mt-3 max-w-[220px]">
                                    Upload a portrait photo anytime from the Admin Dashboard.
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-4 py-3">
                            <p class="font-display text-xl font-bold text-[var(--text-primary)]">
                                {{ $profile?->years_experience ?? '2+' }}
                            </p>
                            <p class="text-xs text-[var(--text-muted)]">Years Building Web Apps</p>
                        </div>
                        <div class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-elevated)] px-4 py-3">
                            <p class="font-display text-xl font-bold text-[var(--text-primary)]">
                                {{ $profile?->projects_completed ?? '9+' }}
                            </p>
                            <p class="text-xs text-[var(--text-muted)]">Shipped Systems &amp; Sites</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
