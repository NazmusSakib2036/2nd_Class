<x-layouts.public
    :meta="$meta"
    :settings="$settings"
    :profile="$profile"
    :footer-social-links="$footerSocialLinks"
    :schema="$projectSchema"
>
    <article class="py-16 sm:py-24">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-xs font-mono text-[var(--text-muted)] hover:text-[var(--text-primary)]">
                        <x-icon name="arrow-left" class="w-3.5 h-3.5" />
                        <span>All Projects</span>
                    </a>
                    <div class="flex items-center gap-2 text-xs font-mono text-[var(--text-muted)]">
                        <span class="px-2.5 py-1 rounded border border-blue-500/25 bg-blue-500/10 text-blue-500 dark:text-blue-400">
                            {{ $project->category }}
                        </span>
                        @if($project->completed_year)
                            <span>{{ $project->completed_year }}</span>
                        @endif
                    </div>
                </div>

                <div class="space-y-3">
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-[var(--text-primary)]">
                        {{ $project->title }}
                    </h1>
                    @if($project->tagline)
                        <p class="text-lg sm:text-xl text-[var(--text-secondary)]">
                            {{ $project->tagline }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if($project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold transition-colors">
                            <x-icon name="external-link" class="w-4 h-4" />
                            <span>Visit Live Application</span>
                        </a>
                    @endif
                    @if($project->github_url)
                        <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg surface-card hover:border-[var(--border-strong)] text-sm font-semibold text-[var(--text-primary)] transition-colors">
                            <x-icon name="github" class="w-4 h-4" />
                            <span>View Source on GitHub</span>
                        </a>
                    @endif
                </div>
            </div>

            @if($project->cover_url)
                <div class="surface-card rounded-xl overflow-hidden">
                    <img
                        src="{{ $project->cover_url }}"
                        alt="{{ $project->title }} preview"
                        class="w-full max-h-[540px] object-cover"
                    >
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-8">
                    <section class="surface-card rounded-xl p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-lg font-bold text-[var(--text-primary)]">Overview</h2>
                        <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed whitespace-pre-line">
                            {{ $project->description }}
                        </p>
                    </section>

                    @if(!empty($project->highlights))
                        <section class="surface-card rounded-xl p-6 sm:p-8 space-y-4">
                            <h2 class="font-display text-lg font-bold text-[var(--text-primary)]">Key Architecture &amp; Features</h2>
                            <ul class="space-y-3">
                                @foreach($project->highlights as $highlight)
                                    <li class="flex items-start gap-3 text-sm sm:text-base text-[var(--text-secondary)]">
                                        <x-icon name="check-circle-2" class="w-4 h-4 text-cyan-500 dark:text-cyan-400 shrink-0 mt-1" />
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if($project->images->isNotEmpty())
                        <section class="space-y-4">
                            <h2 class="font-display text-lg font-bold text-[var(--text-primary)]">Project Screenshots</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($project->images as $image)
                                    <figure class="surface-card rounded-xl overflow-hidden">
                                        <img
                                            src="{{ $image->image_url }}"
                                            alt="{{ $image->caption ?: $project->title.' screenshot' }}"
                                            loading="lazy"
                                            class="w-full aspect-[16/10] object-cover"
                                        >
                                        @if($image->caption)
                                            <figcaption class="px-4 py-2.5 text-xs text-[var(--text-secondary)] border-t border-[var(--border-subtle)]">
                                                {{ $image->caption }}
                                            </figcaption>
                                        @endif
                                    </figure>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                <aside class="lg:col-span-4 space-y-5">
                    <div class="surface-card rounded-xl p-6 space-y-5">
                        @if($project->client_or_role)
                            <div>
                                <p class="text-xs font-mono uppercase tracking-wider text-[var(--text-muted)]">Role / Scope</p>
                                <p class="text-sm font-medium text-[var(--text-primary)] mt-1">{{ $project->client_or_role }}</p>
                            </div>
                        @endif

                        <div>
                            <p class="text-xs font-mono uppercase tracking-wider text-[var(--text-muted)] mb-2.5">Technologies Used</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($project->technologies ?? [] as $tech)
                                    <span class="px-2.5 py-1 rounded-md border border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-xs font-mono text-[var(--text-secondary)]">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="surface-card rounded-xl p-6 space-y-3">
                        <p class="font-display font-semibold text-sm text-[var(--text-primary)]">Interested in a similar build?</p>
                        <p class="text-xs text-[var(--text-secondary)] leading-relaxed">
                            Reach out to discuss architecture, development timelines, or technical consulting.
                        </p>
                        <a href="{{ route('home') }}#contact" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">
                            <x-icon name="mail" class="w-3.5 h-3.5" />
                            <span>Start a Conversation</span>
                        </a>
                    </div>
                </aside>
            </div>

            @if($relatedProjects->isNotEmpty())
                <section class="pt-10 border-t border-[var(--border-subtle)] space-y-6">
                    <h2 class="font-display text-xl font-bold text-[var(--text-primary)]">More Projects</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($relatedProjects as $related)
                            <x-public.project-card :project="$related" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
</x-layouts.public>
