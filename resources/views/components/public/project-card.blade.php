@props(['project'])

@php
    $coverUrl = $project->cover_url;
    $technologies = $project->technologies ?? [];
@endphp

<article class="surface-card-hover rounded-xl overflow-hidden flex flex-col reveal">
    <a href="{{ route('projects.show', $project) }}" class="block relative aspect-[16/10] overflow-hidden border-b border-[var(--border-subtle)] bg-[var(--bg-elevated)] group">
        @if($coverUrl)
            <img
                src="{{ $coverUrl }}"
                alt="{{ $project->title }} screenshot"
                loading="lazy"
                decoding="async"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="w-full h-full p-5 flex flex-col justify-between bg-gradient-to-br from-slate-900 via-[#0d1424] to-[#111827] text-slate-100 relative overflow-hidden">
                <div class="absolute inset-0 bg-grid-pattern opacity-40 pointer-events-none"></div>
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-600/80"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-600/80"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-600/80"></span>
                    </div>
                    <span class="text-[10px] font-mono uppercase tracking-wider px-2 py-0.5 rounded border border-blue-400/25 bg-blue-500/10 text-blue-300">
                        {{ $project->category }}
                    </span>
                </div>
                <div class="relative space-y-1.5 my-auto pt-3">
                    <p class="font-mono text-[11px] text-cyan-400/90">/{{ $project->slug }}</p>
                    <p class="font-display text-xl font-bold tracking-tight text-white group-hover:text-blue-300 transition-colors">
                        {{ $project->title }}
                    </p>
                    @if($project->tagline)
                        <p class="text-xs text-slate-400 line-clamp-2">{{ $project->tagline }}</p>
                    @endif
                </div>
                <div class="relative flex items-center gap-2 pt-2 border-t border-white/10">
                    @foreach(array_slice($technologies, 0, 3) as $tech)
                        <span class="text-[10px] font-mono text-slate-300 bg-white/5 px-2 py-0.5 rounded">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </a>

    <div class="p-6 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 text-xs text-[var(--text-muted)] mb-2.5">
            <span class="font-mono text-blue-500 dark:text-blue-400">{{ $project->category }}</span>
            @if($project->completed_year)
                <span class="font-mono">{{ $project->completed_year }}</span>
            @endif
        </div>

        <h3 class="font-display text-lg font-semibold text-[var(--text-primary)] tracking-tight mb-2">
            <a href="{{ route('projects.show', $project) }}" class="hover:text-blue-500 dark:hover:text-blue-400 transition-colors">
                {{ $project->title }}
            </a>
        </h3>

        <p class="text-sm text-[var(--text-secondary)] leading-relaxed line-clamp-3 mb-5">
            {{ $project->description }}
        </p>

        @if(count($technologies))
            <div class="flex flex-wrap gap-1.5 mt-auto mb-5">
                @foreach(array_slice($technologies, 0, 5) as $tech)
                    <span class="px-2.5 py-1 text-[11px] font-mono rounded-md border border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-[var(--text-secondary)]">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="pt-4 border-t border-[var(--border-subtle)] flex items-center justify-between gap-3">
            <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--text-primary)] hover:text-blue-500 dark:hover:text-blue-400 transition-colors">
                <span>Project Details</span>
                <x-icon name="arrow-right" class="w-3.5 h-3.5" />
            </a>

            <div class="flex items-center gap-2">
                @if($project->github_url)
                    <a
                        href="{{ $project->github_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="{{ $project->title }} GitHub repository"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md border border-[var(--border-subtle)] text-xs text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:border-[var(--border-strong)] transition-colors"
                    >
                        <x-icon name="github" class="w-3.5 h-3.5" />
                        <span>Code</span>
                    </a>
                @endif
                @if($project->live_url)
                    <a
                        href="{{ $project->live_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="{{ $project->title }} live demo"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-blue-600/15 border border-blue-500/30 text-xs font-medium text-blue-500 dark:text-blue-400 hover:bg-blue-600 hover:text-white transition-colors"
                    >
                        <x-icon name="external-link" class="w-3.5 h-3.5" />
                        <span>Live</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</article>
