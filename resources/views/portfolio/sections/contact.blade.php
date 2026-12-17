<section id="contact" class="py-20 lg:py-28">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5 space-y-8">
                <x-public.section-heading
                    eyebrow="Get In Touch"
                    title="Let's Build Something Meaningful"
                    subtitle="Have a web application idea, collaboration inquiry, or engineering opportunity? Send a message directly."
                />

                <div class="space-y-3 reveal">
                    @if($profile?->email)
                        <a href="mailto:{{ $profile->email }}" class="surface-card-hover rounded-xl p-4 flex items-center gap-4">
                            <span class="w-10 h-10 rounded-lg border border-blue-500/25 bg-blue-500/10 flex items-center justify-center text-blue-500 dark:text-blue-400 shrink-0">
                                <x-icon name="mail" class="w-5 h-5" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs text-[var(--text-muted)]">Direct Email</p>
                                <p class="text-sm font-medium text-[var(--text-primary)] truncate">{{ $profile->email }}</p>
                            </div>
                        </a>
                    @endif

                    @if($profile?->location)
                        <div class="surface-card rounded-xl p-4 flex items-center gap-4">
                            <span class="w-10 h-10 rounded-lg border border-violet-500/25 bg-violet-500/10 flex items-center justify-center text-violet-500 dark:text-violet-400 shrink-0">
                                <x-icon name="map-pin" class="w-5 h-5" />
                            </span>
                            <div>
                                <p class="text-xs text-[var(--text-muted)]">Location</p>
                                <p class="text-sm font-medium text-[var(--text-primary)]">{{ $profile->location }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-3 reveal">
                    <h3 class="text-xs font-mono uppercase tracking-wider text-[var(--text-muted)]">
                        Social Profiles
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-2 gap-2.5">
                        @foreach($socialLinks as $social)
                            <a
                                href="{{ $social->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="surface-card-hover rounded-lg px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)]"
                            >
                                <span class="inline-flex items-center gap-2 min-w-0">
                                    <x-icon :name="$social->icon" class="w-4 h-4 text-blue-500 dark:text-blue-400 shrink-0" />
                                    <span class="truncate">{{ $social->platform }}</span>
                                </span>
                                <x-icon name="arrow-up-right" class="w-3.5 h-3.5 opacity-60 shrink-0" />
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 reveal">
                <div class="surface-card rounded-xl p-6 sm:p-8">
                    <h3 class="font-display text-xl font-bold text-[var(--text-primary)] mb-1">
                        Send a Message
                    </h3>
                    <p class="text-sm text-[var(--text-secondary)] mb-6">
                        All inquiries are stored securely and delivered right to my inbox.
                    </p>

                    <div
                        id="contact-form-status"
                        role="status"
                        aria-live="polite"
                        class="{{ session('contact_success') ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-400' : ($errors->any() ? 'border-rose-500/30 bg-rose-500/10 text-rose-400' : 'hidden') }} mb-6 rounded-lg border px-4 py-3 text-sm"
                    >
                        @if(session('contact_success'))
                            {{ session('contact_success') }}
                        @elseif($errors->any())
                            {{ $errors->first() }}
                        @endif
                    </div>

                    <form id="contact-form" action="{{ route('contact.store') }}" method="POST" class="space-y-5" novalidate>
                        @csrf
                        <input type="hidden" name="form_started_at" value="{{ time() }}">
                        <div class="visually-hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" value="">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label for="contact-name" class="block text-xs font-medium text-[var(--text-secondary)]">
                                    Your Name <span class="text-rose-400" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    minlength="2"
                                    maxlength="120"
                                    autocomplete="name"
                                    placeholder="e.g. John Doe"
                                    class="field-input w-full rounded-lg px-3.5 py-2.5 min-h-[46px]"
                                >
                                @error('name')
                                    <p class="text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-1.5">
                                <label for="contact-email" class="block text-xs font-medium text-[var(--text-secondary)]">
                                    Email Address <span class="text-rose-400" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    maxlength="160"
                                    autocomplete="email"
                                    autocorrect="off"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    placeholder="you@example.com"
                                    class="field-input w-full rounded-lg px-3.5 py-2.5 min-h-[46px]"
                                >
                                @error('email')
                                    <p class="text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="contact-subject" class="block text-xs font-medium text-[var(--text-secondary)]">
                                Subject <span class="text-rose-400" aria-hidden="true">*</span>
                            </label>
                            <input
                                type="text"
                                id="contact-subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                required
                                minlength="3"
                                maxlength="200"
                                placeholder="Project inquiry, Laravel development, or collaboration"
                                class="field-input w-full rounded-lg px-3.5 py-2.5 min-h-[46px]"
                            >
                            @error('subject')
                                <p class="text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="contact-message" class="block text-xs font-medium text-[var(--text-secondary)]">
                                Message <span class="text-rose-400" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                required
                                minlength="10"
                                maxlength="4000"
                                placeholder="Tell me about your project scope, timeline, or question..."
                                class="field-input w-full rounded-lg px-3.5 py-2.5 resize-y"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                            <p class="text-xs text-[var(--text-muted)]">
                                Protected by CSRF validation and spam filtering.
                            </p>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 disabled:opacity-60 text-white text-sm font-semibold transition-colors cursor-pointer"
                            >
                                <x-icon name="send" class="w-4 h-4" />
                                <span data-submit-label>Send Message</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
