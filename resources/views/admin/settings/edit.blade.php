<x-layouts.admin title="Website, SEO &amp; Theme Settings">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="surface-card rounded-xl p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <h2 class="font-display font-bold text-base border-b border-[var(--border-subtle)] pb-3">SEO &amp; Open Graph Metadata</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="site_title" class="block text-xs font-medium text-[var(--text-secondary)]">Site Title</label>
                    <input type="text" id="site_title" name="site_title" value="{{ old('site_title', $settings->site_title) }}" required class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="site_tagline" class="block text-xs font-medium text-[var(--text-secondary)]">Site Tagline</label>
                    <input type="text" id="site_tagline" name="site_tagline" value="{{ old('site_tagline', $settings->site_tagline) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="meta_description" class="block text-xs font-medium text-[var(--text-secondary)]">Meta Description</label>
                <textarea id="meta_description" name="meta_description" rows="2" class="field-input w-full rounded-lg px-3.5 py-2.5">{{ old('meta_description', $settings->meta_description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="meta_keywords" class="block text-xs font-medium text-[var(--text-secondary)]">Meta Keywords</label>
                    <input type="text" id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $settings->meta_keywords) }}" class="field-input w-full rounded-lg px-3.5 py-2.5 text-xs">
                </div>
                <div class="space-y-1.5">
                    <label for="canonical_url" class="block text-xs font-medium text-[var(--text-secondary)]">Canonical URL (optional)</label>
                    <input type="url" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $settings->canonical_url) }}" class="field-input w-full rounded-lg px-3.5 py-2.5 text-xs">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="og_title" class="block text-xs font-medium text-[var(--text-secondary)]">Open Graph Title</label>
                    <input type="text" id="og_title" name="og_title" value="{{ old('og_title', $settings->og_title) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <div class="space-y-1.5">
                    <label for="google_analytics_id" class="block text-xs font-medium text-[var(--text-secondary)]">Google Analytics Measurement ID</label>
                    <input type="text" id="google_analytics_id" name="google_analytics_id" value="{{ old('google_analytics_id', $settings->google_analytics_id) }}" placeholder="G-XXXXXXXXXX" class="field-input w-full rounded-lg px-3.5 py-2.5 font-mono text-xs">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="og_description" class="block text-xs font-medium text-[var(--text-secondary)]">Open Graph Description</label>
                <textarea id="og_description" name="og_description" rows="2" class="field-input w-full rounded-lg px-3.5 py-2.5">{{ old('og_description', $settings->og_description) }}</textarea>
            </div>

            <div class="space-y-2">
                <label for="og_image" class="block text-xs font-medium text-[var(--text-secondary)]">Open Graph Share Image (1200x630 recommended)</label>
                @if($settings->og_image_url)
                    <div class="flex items-center gap-4">
                        <img src="{{ $settings->og_image_url }}" alt="OG image" class="w-28 h-16 rounded object-cover border border-[var(--border-subtle)]">
                        <label class="inline-flex items-center gap-2 text-xs text-rose-400">
                            <input type="checkbox" name="remove_og_image" value="1">
                            <span>Remove OG image</span>
                        </label>
                    </div>
                @endif
                <input type="file" id="og_image" name="og_image" accept="image/jpeg,image/png,image/webp" class="text-xs text-[var(--text-secondary)]">
            </div>

            <label class="inline-flex items-center gap-2 text-xs cursor-pointer">
                <input type="checkbox" name="robots_index" value="1" @checked(old('robots_index', $settings->robots_index))>
                <span>Allow search engines to index public portfolio (robots.txt)</span>
            </label>
        </div>

        <div class="space-y-4 pt-4 border-t border-[var(--border-subtle)]">
            <h2 class="font-display font-bold text-base">Theme &amp; Contact Notification Settings</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div class="space-y-1.5">
                    <label for="default_theme" class="block text-xs font-medium text-[var(--text-secondary)]">Default Portfolio Theme</label>
                    <select id="default_theme" name="default_theme" class="field-input w-full rounded-lg px-3.5 py-2.5 text-sm">
                        <option value="dark" @selected(old('default_theme', $settings->default_theme) === 'dark')>Dark (Default)</option>
                        <option value="light" @selected(old('default_theme', $settings->default_theme) === 'light')>Light</option>
                        <option value="system" @selected(old('default_theme', $settings->default_theme) === 'system')>Follow System Preference</option>
                    </select>
                </div>
                <label class="inline-flex items-center gap-2 text-xs pt-5 cursor-pointer">
                    <input type="checkbox" name="allow_theme_toggle" value="1" @checked(old('allow_theme_toggle', $settings->allow_theme_toggle))>
                    <span>Show Dark/Light mode switch in public navbar</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div class="space-y-1.5">
                    <label for="contact_notification_email" class="block text-xs font-medium text-[var(--text-secondary)]">Contact Notification Email</label>
                    <input type="email" id="contact_notification_email" name="contact_notification_email" value="{{ old('contact_notification_email', $settings->contact_notification_email) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
                </div>
                <label class="inline-flex items-center gap-2 text-xs pt-5 cursor-pointer">
                    <input type="checkbox" name="email_notifications_enabled" value="1" @checked(old('email_notifications_enabled', $settings->email_notifications_enabled))>
                    <span>Send email notifications on new contact messages</span>
                </label>
            </div>

            <div class="space-y-1.5">
                <label for="footer_text" class="block text-xs font-medium text-[var(--text-secondary)]">Footer Attribution Text</label>
                <input type="text" id="footer_text" name="footer_text" value="{{ old('footer_text', $settings->footer_text) }}" class="field-input w-full rounded-lg px-3.5 py-2.5">
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold cursor-pointer">
                Save Settings
            </button>
        </div>
    </form>
</x-layouts.admin>
