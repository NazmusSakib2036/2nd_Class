@props([
    'meta' => [],
    'settings' => null,
    'profile' => null,
    'footerSocialLinks' => collect(),
    'schema' => null,
])

@php
    $defaultTheme = $settings?->default_theme ?? 'dark';
    $allowThemeToggle = $settings?->allow_theme_toggle ?? true;
    $initialColorScheme = $defaultTheme === 'system' ? 'light dark' : $defaultTheme;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-default-theme="{{ $defaultTheme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="{{ $initialColorScheme }}">
    <script>
        (function () {
            var root = document.documentElement;
            var meta = document.querySelector('meta[name="color-scheme"]');
            var def = root.dataset.defaultTheme || 'dark';
            var theme = def;
            try {
                var stored = localStorage.getItem('ns-theme');
                if (stored === 'dark' || stored === 'light') {
                    theme = stored;
                } else if (def === 'system') {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
            } catch (e) {
                if (def === 'system') {
                    theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
            }
            root.classList.remove('dark', 'light');
            root.classList.add(theme);
            root.dataset.theme = theme;
            if (meta) meta.setAttribute('content', theme);
        })();
    </script>

    <title>{{ $meta['title'] ?? 'Nazmus Sakib — Full-Stack Web Developer' }}</title>
    @if(!empty($meta['description']))
        <meta name="description" content="{{ $meta['description'] }}">
    @endif
    @if(!empty($meta['keywords']))
        <meta name="keywords" content="{{ $meta['keywords'] }}">
    @endif
    <meta name="robots" content="{{ $meta['robots'] ?? 'index, follow' }}">
    @if(!empty($meta['canonical']))
        <link rel="canonical" href="{{ $meta['canonical'] }}">
    @endif

    <!-- Open Graph -->
    <meta property="og:type" content="{{ $meta['og_type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $meta['og_title'] ?? ($meta['title'] ?? 'Nazmus Sakib') }}">
    @if(!empty($meta['og_description']))
        <meta property="og:description" content="{{ $meta['og_description'] }}">
    @endif
    <meta property="og:url" content="{{ $meta['canonical'] ?? url()->current() }}">
    @if(!empty($meta['og_image']))
        <meta property="og:image" content="{{ $meta['og_image'] }}">
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="{{ !empty($meta['og_image']) ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $meta['og_title'] ?? ($meta['title'] ?? 'Nazmus Sakib') }}">
    @if(!empty($meta['og_description']))
        <meta name="twitter:description" content="{{ $meta['og_description'] }}">
    @endif

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%230d121c'/%3E%3Crect x='2' y='2' width='60' height='60' rx='10' fill='none' stroke='%233b82f6' stroke-opacity='.5' stroke-width='2'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='%23f1f5f9' font-family='sans-serif' font-weight='700' font-size='26'%3ENS%3C/text%3E%3C/svg%3E">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if($schema)
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @if($settings?->google_analytics_id)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings->google_analytics_id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $settings->google_analytics_id }}');
        </script>
    @endif
</head>
<body class="min-h-screen flex flex-col selection:bg-blue-500/25 selection:text-blue-300">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:rounded-lg focus:bg-blue-600 focus:text-white focus:text-sm focus:font-medium">
        Skip to content
    </a>

    <x-public.navbar :profile="$profile" :allow-theme-toggle="$allowThemeToggle" />

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-public.footer :profile="$profile" :settings="$settings" :social-links="$footerSocialLinks" />
</body>
</html>
