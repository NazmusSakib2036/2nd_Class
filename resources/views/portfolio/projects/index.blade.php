<x-layouts.public
    :meta="$meta"
    :settings="$settings"
    :profile="$profile"
    :footer-social-links="$footerSocialLinks"
>
    <section class="py-16 sm:py-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="space-y-3">
                    <a href="{{ route('home') }}#projects" class="inline-flex items-center gap-1.5 text-xs font-mono text-[var(--text-muted)] hover:text-[var(--text-primary)]">
                        <x-icon name="arrow-left" class="w-3.5 h-3.5" />
                        <span>Back to Portfolio</span>
                    </a>
                    <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-[var(--text-primary)]">
                        Project Archive
                    </h1>
                    <p class="text-sm sm:text-base text-[var(--text-secondary)] max-w-2xl">
                        Explore web applications, AI experiments, security tools, and client platforms built with Laravel, PHP, React, Next.js, and MySQL.
                    </p>
                </div>

                <search>
                    <form action="{{ route('projects.index') }}" method="GET" class="flex items-center gap-2">
                        @if($activeCategory !== 'All')
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                        @endif
                        <label for="project-search" class="sr-only">Search projects</label>
                        <input
                            type="search"
                            id="project-search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Search projects..."
                            class="field-input rounded-lg px-3.5 py-2 text-sm w-56 sm:w-64"
                        >
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium cursor-pointer">
                            Search
                        </button>
                    </form>
                </search>
            </div>

            <div class="flex flex-wrap gap-2 pb-2 border-b border-[var(--border-subtle)]">
                <a
                    href="{{ route('projects.index', array_filter(['q' => $search])) }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $activeCategory === 'All' ? 'bg-blue-600 text-white' : 'surface-card text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}"
                >
                    All ({{ $projects->count() }})
                </a>
                @foreach($categories as $category)
                    <a
                        href="{{ route('projects.index', array_filter(['category' => $category, 'q' => $search])) }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $activeCategory === $category ? 'bg-blue-600 text-white' : 'surface-card text-[var(--text-secondary)] hover:text-[var(--text-primary)]' }}"
                    >
                        {{ $category }}
                    </a>
                @endforeach
            </div>

            @if($projects->isEmpty())
                <div class="surface-card rounded-xl p-12 text-center space-y-3">
                    <x-icon name="folder-search" class="w-8 h-8 text-[var(--text-muted)] mx-auto" />
                    <p class="font-display font-semibold text-base text-[var(--text-primary)]">No matching projects found</p>
                    <p class="text-sm text-[var(--text-secondary)]">Try clearing your search or selecting a different category.</p>
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold">
                        Reset Filters
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($projects as $project)
                        <x-public.project-card :project="$project" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
