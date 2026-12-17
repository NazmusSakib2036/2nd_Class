@props([
    'profile' => null,
    'settings' => null,
    'socialLinks' => collect(),
])

<footer class="border-t border-[var(--border-subtle)] bg-[var(--bg-surface)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-[var(--border-subtle)]">
            <div class="md:col-span-5 space-y-3">
                <div class="inline-flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-blue-500/40 bg-blue-500/10 font-display font-bold text-sm text-[var(--text-primary)]">
                        {{ $profile?->initials ?: 'NS' }}
                    </span>
                    <div>
                        <p class="font-display font-semibold text-base text-[var(--text-primary)]">
                            {{ $profile?->full_name ?? 'Nazmus Sakib' }}
                        </p>
                        <p class="text-xs text-[var(--text-muted)]">
                            {{ $profile?->headline ?? 'Full-Stack Web Developer' }}
                        </p>
                    </div>
                </div>
                <p class="text-sm text-[var(--text-secondary)] max-w-sm leading-relaxed">
                    {{ $profile?->hero_intro ?? 'Building modern, scalable, and user-focused web applications.' }}
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)]">Explore</h2>
                <ul class="space-y-2 text-sm text-[var(--text-secondary)]">
                    <li><a href="{{ route('home') }}#about" class="hover:text-[var(--text-primary)] transition-colors">About</a></li>
                    <li><a href="{{ route('home') }}#skills" class="hover:text-[var(--text-primary)] transition-colors">Technical Skills</a></li>
                    <li><a href="{{ route('projects.index') }}" class="hover:text-[var(--text-primary)] transition-colors">All Projects</a></li>
                    <li><a href="{{ route('home') }}#experience" class="hover:text-[var(--text-primary)] transition-colors">Experience</a></li>
                    <li><a href="{{ route('home') }}#contact" class="hover:text-[var(--text-primary)] transition-colors">Contact</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-[var(--text-muted)]">Connect</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($socialLinks as $social)
                        <a
                            href="{{ $social->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $social->platform }}"
                            title="{{ $social->label }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-elevated)] text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:border-[var(--border-strong)] transition-colors"
                        >
                            <x-icon :name="$social->icon" class="w-3.5 h-3.5" />
                            <span>{{ $social->platform }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[var(--text-muted)]">
            <p>
                &copy; {{ date('Y') }} {{ $profile?->full_name ?? 'Nazmus Sakib' }}.
                {{ $settings?->footer_text ?? 'All rights reserved.' }}
            </p>
            <div class="flex items-center gap-4">
                <a href="{{ route('seo.sitemap') }}" class="hover:text-[var(--text-secondary)] transition-colors">Sitemap</a>
                <a href="{{ route('admin.login') }}" class="hover:text-[var(--text-secondary)] transition-colors">Admin Portal</a>
            </div>
        </div>
    </div>
</footer>
