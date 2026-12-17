@props([
    'profile' => null,
    'allowThemeToggle' => true,
])

@php
    $isHome = request()->routeIs('home');
    $base = $isHome ? '' : route('home');
    $navItems = [
        ['label' => 'Home', 'href' => $isHome ? '#home' : route('home'), 'section' => 'home'],
        ['label' => 'About', 'href' => "{$base}#about", 'section' => 'about'],
        ['label' => 'Skills', 'href' => "{$base}#skills", 'section' => 'skills'],
        ['label' => 'Services', 'href' => "{$base}#services", 'section' => 'services'],
        ['label' => 'Projects', 'href' => "{$base}#projects", 'section' => 'projects'],
        ['label' => 'Experience', 'href' => "{$base}#experience", 'section' => 'experience'],
        ['label' => 'Education', 'href' => "{$base}#education", 'section' => 'education'],
        ['label' => 'Contact', 'href' => "{$base}#contact", 'section' => 'contact'],
    ];
    $initials = $profile?->initials ?: 'NS';
@endphp

<header class="sticky top-0 z-40 glass-nav">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-500 rounded-md">
            <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-blue-500/40 bg-blue-500/10 font-display font-bold text-sm tracking-tight text-[var(--text-primary)] group-hover:border-blue-400 transition-colors">
                {{ $initials }}
            </span>
            <span class="hidden sm:inline-block font-display font-semibold text-sm tracking-tight text-[var(--text-primary)]">
                {{ $profile?->full_name ?? 'Nazmus Sakib' }}
            </span>
        </a>

        <nav aria-label="Primary navigation" class="hidden lg:flex items-center gap-1">
            @foreach($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if($isHome) data-nav-section="{{ $item['section'] }}" @endif
                    class="px-3 py-2 text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] rounded-md transition-colors focus-visible:outline-2 focus-visible:outline-blue-500"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @if($allowThemeToggle)
                <button
                    type="button"
                    data-theme-toggle
                    aria-label="Toggle color theme"
                    aria-pressed="true"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg surface-card text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:border-[var(--border-strong)] transition-colors cursor-pointer"
                >
                    <span data-theme-icon="sun"><x-icon name="sun" class="w-4 h-4" /></span>
                    <span data-theme-icon="moon" class="hidden"><x-icon name="moon" class="w-4 h-4" /></span>
                </button>
            @endif

            <a
                href="{{ "{$base}#contact" }}"
                class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-medium bg-blue-600 hover:bg-blue-500 text-white transition-colors"
            >
                <span>Hire Me</span>
                <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </a>

            <button
                type="button"
                data-open-dialog="mobile-nav-dialog"
                aria-label="Open navigation menu"
                aria-controls="mobile-nav-dialog"
                class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg surface-card text-[var(--text-secondary)] hover:text-[var(--text-primary)] cursor-pointer"
            >
                <x-icon name="menu" class="w-4 h-4" />
            </button>
        </div>
    </div>
</header>

<dialog
    id="mobile-nav-dialog"
    closedby="any"
    aria-labelledby="mobile-nav-title"
    class="app-dialog m-0 ml-auto h-full max-h-full w-80 max-w-[85vw] border-l border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--text-primary)] p-0 shadow-2xl"
>
    <div class="flex flex-col h-full">
        <div class="flex items-center justify-between px-5 h-16 border-b border-[var(--border-subtle)]">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-blue-500/40 bg-blue-500/10 font-display font-bold text-xs">
                    {{ $initials }}
                </span>
                <span id="mobile-nav-title" class="font-display font-semibold text-sm">Navigation</span>
            </div>
            <button
                type="button"
                data-close-dialog
                aria-label="Close navigation menu"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg surface-card text-[var(--text-secondary)] hover:text-[var(--text-primary)] cursor-pointer"
            >
                <x-icon name="x" class="w-4 h-4" />
            </button>
        </div>

        <nav aria-label="Mobile navigation" class="flex-1 overflow-y-auto px-4 py-5 space-y-1">
            @foreach($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-lg text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-elevated)] transition-colors"
                >
                    <span>{{ $item['label'] }}</span>
                    <x-icon name="chevron-right" class="w-4 h-4 opacity-50" />
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-[var(--border-subtle)] space-y-2">
            @if($profile?->has_cv)
                <a href="{{ route('cv.download') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium surface-card hover:border-[var(--border-strong)]">
                    <x-icon name="download" class="w-4 h-4 text-cyan-400" />
                    <span>Download CV</span>
                </a>
            @endif
            <a href="{{ "{$base}#contact" }}" data-close-dialog class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-medium bg-blue-600 hover:bg-blue-500 text-white">
                <x-icon name="mail" class="w-4 h-4" />
                <span>Contact Me</span>
            </a>
        </div>
    </div>
</dialog>
