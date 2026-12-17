<!DOCTYPE html>
<html lang="en" class="dark" data-default-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="dark">
    <title>Admin Sign In — Nazmus Sakib Portfolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-grid-pattern">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center w-12 h-12 rounded-xl border border-blue-500/40 bg-blue-500/10 font-display font-extrabold text-base text-[var(--text-primary)]">
                NS
            </a>
            <h1 class="font-display text-2xl font-bold text-[var(--text-primary)]">Admin Portal</h1>
            <p class="text-sm text-[var(--text-secondary)]">Sign in to manage Nazmus Sakib's portfolio content.</p>
        </div>

        <div class="surface-card rounded-xl p-6 sm:p-8 space-y-5 shadow-2xl">
            @if(session('status'))
                <div role="status" class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs text-emerald-400">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-400">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="login-email" class="block text-xs font-medium text-[var(--text-secondary)]">
                        Email Address
                    </label>
                    <input
                        type="email"
                        id="login-email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        autocorrect="off"
                        autocapitalize="none"
                        spellcheck="false"
                        placeholder="admin@nazmussakib.dev"
                        class="field-input w-full rounded-lg px-3.5 py-2.5 min-h-[46px]"
                    >
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="login-password" class="block text-xs font-medium text-[var(--text-secondary)]">
                            Password
                        </label>
                        <button
                            type="button"
                            id="toggle-login-password"
                            aria-pressed="false"
                            aria-label="Show password"
                            class="text-xs text-blue-500 hover:text-blue-400 cursor-pointer"
                        >
                            Show
                        </button>
                    </div>
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="field-input w-full rounded-lg px-3.5 py-2.5 min-h-[46px]"
                    >
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-[var(--text-secondary)] cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-[var(--border-strong)]">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('home') }}" class="text-xs text-[var(--text-muted)] hover:text-[var(--text-primary)]">
                        &larr; Public Site
                    </a>
                </div>

                <button type="submit" class="w-full py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold transition-colors cursor-pointer">
                    Sign In to Dashboard
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('toggle-login-password');
            var input = document.getElementById('login-password');
            if (!btn || !input) return;
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show ? 'true' : 'false');
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                btn.textContent = show ? 'Hide' : 'Show';
            });
        })();
    </script>
</body>
</html>
