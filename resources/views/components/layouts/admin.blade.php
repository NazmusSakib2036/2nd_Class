@props(['title' => 'Admin Dashboard'])

@php
    $unreadMessages = \App\Models\ContactMessage::query()->unread()->count();
    $navGroups = [
        [
            'label' => 'Overview',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'layout-dashboard'],
                ['label' => 'Inbox Messages', 'route' => 'admin.messages.index', 'active' => 'admin.messages.*', 'icon' => 'inbox', 'badge' => $unreadMessages],
            ],
        ],
        [
            'label' => 'Portfolio Content',
            'items' => [
                ['label' => 'Profile, Hero & CV', 'route' => 'admin.profile.edit', 'active' => 'admin.profile.*', 'icon' => 'user-cog'],
                ['label' => 'Projects', 'route' => 'admin.projects.index', 'active' => 'admin.projects.*', 'icon' => 'folder-git-2'],
                ['label' => 'Skills & Categories', 'route' => 'admin.skills.index', 'active' => 'admin.skills.*', 'icon' => 'cpu'],
                ['label' => 'Services', 'route' => 'admin.services.index', 'active' => 'admin.services.*', 'icon' => 'briefcase'],
                ['label' => 'Experience', 'route' => 'admin.experiences.index', 'active' => 'admin.experiences.*', 'icon' => 'history'],
                ['label' => 'Education', 'route' => 'admin.educations.index', 'active' => 'admin.educations.*', 'icon' => 'graduation-cap'],
                ['label' => 'Achievements', 'route' => 'admin.achievements.index', 'active' => 'admin.achievements.*', 'icon' => 'award'],
                ['label' => 'Social Links', 'route' => 'admin.social-links.index', 'active' => 'admin.social-links.*', 'icon' => 'share-2'],
            ],
        ],
        [
            'label' => 'System',
            'items' => [
                ['label' => 'SEO & Theme Settings', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*', 'icon' => 'settings'],
            ],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="en" data-default-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="dark">
    <script>
        (function () {
            var root = document.documentElement;
            var meta = document.querySelector('meta[name="color-scheme"]');
            var theme = 'dark';
            try {
                var stored = localStorage.getItem('ns-theme');
                if (stored === 'dark' || stored === 'light') theme = stored;
            } catch (e) {}
            root.classList.remove('dark', 'light');
            root.classList.add(theme);
            root.dataset.theme = theme;
            if (meta) meta.setAttribute('content', theme);
        })();
    </script>
    <title>{{ $title }} — NS Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex bg-[var(--bg-canvas)] text-[var(--text-primary)]">
    <!-- Desktop Sidebar -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 border-r border-[var(--border-subtle)] bg-[var(--bg-surface)]">
        <div class="h-16 px-5 flex items-center justify-between border-b border-[var(--border-subtle)]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-blue-500/40 bg-blue-500/10 font-display font-bold text-xs">NS</span>
                <div>
                    <p class="font-display font-bold text-sm leading-none">Portfolio Admin</p>
                    <p class="text-[11px] font-mono text-[var(--text-muted)] mt-0.5">Control Panel</p>
                </div>
            </a>
        </div>

        <nav aria-label="Admin sidebar" class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
            @foreach($navGroups as $group)
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-mono uppercase tracking-widest text-[var(--text-muted)] mb-2">
                        {{ $group['label'] }}
                    </p>
                    @foreach($group['items'] as $item)
                        @php $isActive = request()->routeIs($item['active']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ $isActive ? 'bg-blue-600/15 text-blue-500 dark:text-blue-400 border border-blue-500/30' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-elevated)]' }}"
                        >
                            <span class="flex items-center gap-2.5 min-w-0">
                                <x-icon :name="$item['icon']" class="w-4 h-4 shrink-0" />
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            @if(!empty($item['badge']))
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono bg-blue-600 text-white">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="p-3 border-t border-[var(--border-subtle)] space-y-2">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg surface-card hover:border-[var(--border-strong)] text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]">
                <x-icon name="external-link" class="w-3.5 h-3.5" />
                <span>View Public Portfolio</span>
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg border border-rose-500/25 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-medium text-rose-400 cursor-pointer">
                    <x-icon name="log-out" class="w-3.5 h-3.5" />
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 glass-nav">
            <div class="flex items-center gap-3 min-w-0">
                <button
                    type="button"
                    data-open-dialog="admin-mobile-drawer"
                    aria-label="Open admin menu"
                    class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg surface-card text-[var(--text-secondary)] cursor-pointer"
                >
                    <x-icon name="menu" class="w-4 h-4" />
                </button>
                <h1 class="font-display font-bold text-base sm:text-lg truncate">{{ $title }}</h1>
            </div>

            <div class="flex items-center gap-2.5">
                <button
                    type="button"
                    data-theme-toggle
                    aria-label="Toggle color theme"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg surface-card text-[var(--text-secondary)] hover:text-[var(--text-primary)] cursor-pointer"
                >
                    <span data-theme-icon="sun"><x-icon name="sun" class="w-4 h-4" /></span>
                    <span data-theme-icon="moon" class="hidden"><x-icon name="moon" class="w-4 h-4" /></span>
                </button>
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg surface-card text-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-[var(--text-secondary)]">{{ auth()->user()?->name }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
            @if(session('status'))
                <div role="status" class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400 flex items-center gap-2.5">
                    <x-icon name="check-circle-2" class="w-4 h-4 shrink-0" />
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-400 space-y-1">
                    <p class="font-semibold">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <!-- Mobile Admin Drawer -->
    <dialog id="admin-mobile-drawer" closedby="any" aria-label="Admin Navigation" class="app-dialog m-0 h-full max-h-full w-72 border-r border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--text-primary)] p-0">
        <div class="flex flex-col h-full">
            <div class="h-16 px-4 flex items-center justify-between border-b border-[var(--border-subtle)]">
                <span class="font-display font-bold text-sm">NS Admin Menu</span>
                <button type="button" data-close-dialog aria-label="Close menu" class="w-8 h-8 rounded-lg surface-card inline-flex items-center justify-center cursor-pointer">
                    <x-icon name="x" class="w-4 h-4" />
                </button>
            </div>
            <nav class="flex-1 overflow-y-auto p-3 space-y-5">
                @foreach($navGroups as $group)
                    <div class="space-y-1">
                        <p class="px-3 text-[10px] font-mono uppercase tracking-widest text-[var(--text-muted)]">{{ $group['label'] }}</p>
                        @foreach($group['items'] as $item)
                            @php $isActive = request()->routeIs($item['active']); @endphp
                            <a href="{{ route($item['route']) }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium {{ $isActive ? 'bg-blue-600/15 text-blue-400' : 'text-[var(--text-secondary)]' }}">
                                <span class="flex items-center gap-2.5">
                                    <x-icon :name="$item['icon']" class="w-4 h-4" />
                                    <span>{{ $item['label'] }}</span>
                                </span>
                                @if(!empty($item['badge']))
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-blue-600 text-white">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
            <div class="p-3 border-t border-[var(--border-subtle)] space-y-2">
                <a href="{{ route('home') }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg surface-card text-xs">View Public Site</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-lg bg-rose-500/10 text-rose-400 text-xs font-medium cursor-pointer">Sign Out</button>
                </form>
            </div>
        </div>
    </dialog>
</body>
</html>
