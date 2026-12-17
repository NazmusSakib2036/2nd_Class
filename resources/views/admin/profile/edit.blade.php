<x-layouts.admin title="Profile, Hero &amp; CV Management">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Main Profile & Hero Form -->
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-8 surface-card rounded-xl p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="border-b border-[var(--border-subtle)] pb-4">
                <h2 class="font-display font-bold text-base">Identity &amp; Hero Section</h2>
                <p class="text-xs text-[var(--text-secondary)]">Controls your navbar brand, hero greeting, typing phrases, and About Me copy.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="full_name" class="block text-xs font-medium text-[var(--text-secondary)]">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="initials" class="block text-xs font-medium text-[var(--text-secondary)]">Monogram Initials</label>
                    <input type="text" id="initials" name="initials" value="{{ old('initials', $profile->initials) }}" required maxlength="10" class="field-input w-full rounded-lg px-3.5 py-2.5 font-mono uppercase">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label for="hero_greeting" class="block text-xs font-medium text-[var(--text-secondary)]">Hero Greeting</label>
                    <input type="text" id="hero_greeting" name="hero_greeting" value="{{ old('hero_greeting', $profile->hero_greeting) }}" required class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="sm:col-span-2 space-y-1.5">
                    <label for="headline" class="block text-xs font-medium text-[var(--text-secondary)]">Professional Headline</label>
                    <input type="text" id="headline" name="headline" value="{{ old('headline', $profile->headline) }}" required class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="hero_intro" class="block text-xs font-medium text-[var(--text-secondary)]">Hero Introduction Statement</label>
                <textarea id="hero_intro" name="hero_intro" rows="2" required class="field-input w-full rounded-lg px-3.5 py-2.5">{{ old('hero_intro', $profile->hero_intro) }}</textarea>
            </div>

            <div class="space-y-1.5">
                <label for="typing_phrases_text" class="block text-xs font-medium text-[var(--text-secondary)]">Animated Typing Phrases (one per line)</label>
                <textarea id="typing_phrases_text" name="typing_phrases_text" rows="4" class="field-input w-full rounded-lg px-3.5 py-2.5 font-mono text-xs">{{ old('typing_phrases_text', implode("\n", $profile->typing_phrases ?? [])) }}</textarea>
            </div>

            <div class="border-t border-[var(--border-subtle)] pt-5 space-y-4">
                <h3 class="font-display font-semibold text-sm">About Me Section</h3>

                <div class="space-y-1.5">
                    <label for="about_title" class="block text-xs font-medium text-[var(--text-secondary)]">About Title</label>
                    <input type="text" id="about_title" name="about_title" value="{{ old('about_title', $profile->about_title) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>

                <div class="space-y-1.5">
                    <label for="about_bio" class="block text-xs font-medium text-[var(--text-secondary)]">Biography (separate paragraphs with a blank line)</label>
                    <textarea id="about_bio" name="about_bio" rows="6" required class="field-input w-full rounded-lg px-3.5 py-2.5">{{ old('about_bio', $profile->about_bio) }}</textarea>
                </div>
            </div>

            <div class="border-t border-[var(--border-subtle)] pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="location" class="block text-xs font-medium text-[var(--text-secondary)]">Location</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $profile->location) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-medium text-[var(--text-secondary)]">Public Contact Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="years_experience" class="block text-xs font-medium text-[var(--text-secondary)]">Experience Metric</label>
                    <input type="text" id="years_experience" name="years_experience" value="{{ old('years_experience', $profile->years_experience) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="projects_completed" class="block text-xs font-medium text-[var(--text-secondary)]">Projects Metric</label>
                    <input type="text" id="projects_completed" name="projects_completed" value="{{ old('projects_completed', $profile->projects_completed) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div class="space-y-1.5">
                    <label for="availability_status" class="block text-xs font-medium text-[var(--text-secondary)]">Availability Badge Text</label>
                    <input type="text" id="availability_status" name="availability_status" value="{{ old('availability_status', $profile->availability_status) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <label class="inline-flex items-center gap-2.5 text-xs font-medium pt-5 cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $profile->is_available))>
                    <span>Show "Available" live badge in Hero</span>
                </label>
            </div>

            <div class="border-t border-[var(--border-subtle)] pt-5 space-y-3">
                <label for="profile_image" class="block text-xs font-medium text-[var(--text-secondary)]">Profile Portrait Image (JPG, PNG, WebP, max 4MB)</label>
                @if($profile->profile_image_url)
                    <div class="flex items-center gap-4">
                        <img src="{{ $profile->profile_image_url }}" alt="Current portrait" class="w-16 h-16 rounded-lg object-cover border border-[var(--border-subtle)]">
                        <label class="inline-flex items-center gap-2 text-xs text-rose-400 cursor-pointer">
                            <input type="checkbox" name="remove_profile_image" value="1">
                            <span>Remove current image</span>
                        </label>
                    </div>
                @endif
                <input type="file" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/webp" class="text-xs text-[var(--text-secondary)]">
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold cursor-pointer">
                    Save Profile &amp; Hero
                </button>
            </div>
        </form>

        <!-- CV / Resume Management Card -->
        <aside class="lg:col-span-4 space-y-6">
            <div class="surface-card rounded-xl p-6 space-y-4">
                <div class="flex items-center gap-2.5">
                    <x-icon name="file-text" class="w-5 h-5 text-cyan-500" />
                    <h2 class="font-display font-bold text-base">CV / Resume File</h2>
                </div>
                <p class="text-xs text-[var(--text-secondary)] leading-relaxed">
                    Upload a PDF resume served from the Hero "Download CV" button.
                </p>

                @if($profile->has_cv)
                    <div class="rounded-lg border border-[var(--border-subtle)] bg-[var(--bg-elevated)] p-3.5 space-y-2">
                        <p class="text-xs font-medium truncate">{{ $profile->cv_filename ?: 'CV.pdf' }}</p>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('cv.download') }}" target="_blank" class="px-3 py-1.5 rounded-md surface-card text-xs font-medium hover:border-[var(--border-strong)]">
                                Download
                            </a>
                            <form action="{{ route('admin.profile.cv.delete') }}" method="POST" onsubmit="return confirm('Remove current CV file?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-md bg-rose-500/10 text-rose-400 text-xs font-medium cursor-pointer">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <p class="text-xs text-amber-400">No CV uploaded yet.</p>
                @endif

                <form action="{{ route('admin.profile.cv.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-3 pt-2 border-t border-[var(--border-subtle)]">
                    @csrf
                    <div>
                        <label for="cv_file" class="block text-xs font-medium text-[var(--text-secondary)] mb-1.5">Upload New PDF (max 10MB)</label>
                        <input type="file" id="cv_file" name="cv_file" accept="application/pdf" required class="w-full text-xs text-[var(--text-secondary)]">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                        Upload CV PDF
                    </button>
                </form>
            </div>
        </aside>
    </div>
</x-layouts.admin>
