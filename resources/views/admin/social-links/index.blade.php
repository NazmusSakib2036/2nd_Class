<x-layouts.admin title="Social Links">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.social-links.store') }}" method="POST" class="lg:col-span-4 surface-card rounded-xl p-5 space-y-4">
            @csrf
            <h2 class="font-display font-bold text-sm">Add Social Profile</h2>
            <div class="space-y-1">
                <label for="soc-plat" class="block text-xs text-[var(--text-secondary)]">Platform</label>
                <input type="text" id="soc-plat" name="platform" required placeholder="e.g. X / Twitter" class="field-input w-full rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="space-y-1">
                <label for="soc-label" class="block text-xs text-[var(--text-secondary)]">Display Label</label>
                <input type="text" id="soc-label" name="label" required class="field-input w-full rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="space-y-1">
                <label for="soc-url" class="block text-xs text-[var(--text-secondary)]">Profile URL</label>
                <input type="url" id="soc-url" name="url" required placeholder="https://..." class="field-input w-full rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="soc-icon" class="block text-xs text-[var(--text-secondary)]">Lucide Icon</label>
                    <input type="text" id="soc-icon" name="icon" value="link" required class="field-input w-full rounded-lg px-3 py-2 text-xs font-mono">
                </div>
                <div class="space-y-1">
                    <label for="soc-order" class="block text-xs text-[var(--text-secondary)]">Order</label>
                    <input type="number" id="soc-order" name="sort_order" value="0" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="flex flex-wrap gap-3 text-xs">
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="show_in_hero" value="1"> Show in Hero</label>
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="show_in_footer" value="1" checked> Show in Footer</label>
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                Add Social Link
            </button>
        </form>

        <div class="lg:col-span-8 space-y-3">
            @foreach($socialLinks as $link)
                <div class="surface-card rounded-xl p-4 space-y-3">
                    <form action="{{ route('admin.social-links.update', $link) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                            <input type="text" name="platform" value="{{ $link->platform }}" required class="field-input rounded-lg px-3 py-1.5 text-xs font-semibold">
                            <input type="text" name="label" value="{{ $link->label }}" required class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="text" name="icon" value="{{ $link->icon }}" required class="field-input rounded-lg px-3 py-1.5 text-xs font-mono">
                            <input type="number" name="sort_order" value="{{ $link->sort_order }}" class="field-input rounded-lg px-3 py-1.5 text-xs">
                        </div>
                        <input type="url" name="url" value="{{ $link->url }}" required class="field-input w-full rounded-lg px-3 py-1.5 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap gap-3 text-xs">
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="show_in_hero" value="1" @checked($link->show_in_hero)> Hero</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="show_in_footer" value="1" @checked($link->show_in_footer)> Footer</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" @checked($link->is_active)> Active</label>
                            </div>
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Save</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.social-links.destroy', $link) }}" method="POST" onsubmit="return confirm('Remove social link?');" class="flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-400 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
