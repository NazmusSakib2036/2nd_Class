@props([
    'eyebrow',
    'title',
    'subtitle' => null,
    'align' => 'left',
])

<div class="{{ $align === 'center' ? 'text-center mx-auto max-w-2xl' : 'max-w-2xl' }} space-y-3 reveal">
    <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-widest text-cyan-500 dark:text-cyan-400">
        <span class="w-5 h-px bg-cyan-500/60"></span>
        <span>{{ $eyebrow }}</span>
    </div>
    <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-[var(--text-primary)]">
        {{ $title }}
    </h2>
    @if($subtitle)
        <p class="text-sm sm:text-base text-[var(--text-secondary)] leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>
