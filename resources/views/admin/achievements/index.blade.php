<x-layouts.admin title="Achievements &amp; Activities">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.achievements.store') }}" method="POST" class="lg:col-span-4 surface-card rounded-xl p-5 space-y-4">
            @csrf
            <h2 class="font-display font-bold text-sm">Add Achievement</h2>
            <div class="space-y-1">
                <label for="ach-title" class="block text-xs text-[var(--text-secondary)]">Title</label>
                <input type="text" id="ach-title" name="title" required class="field-input w-full rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="space-y-1">
                <label for="ach-cat" class="block text-xs text-[var(--text-secondary)]">Category</label>
                <select id="ach-cat" name="category" required class="field-input w-full rounded-lg px-3 py-2 text-xs">
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="ach-org" class="block text-xs text-[var(--text-secondary)]">Issuer / Org</label>
                    <input type="text" id="ach-org" name="issuer_or_org" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="space-y-1">
                    <label for="ach-date" class="block text-xs text-[var(--text-secondary)]">Date / Period</label>
                    <input type="text" id="ach-date" name="date_label" placeholder="2025" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="ach-icon" class="block text-xs text-[var(--text-secondary)]">Lucide Icon</label>
                    <input type="text" id="ach-icon" name="icon" value="award" required class="field-input w-full rounded-lg px-3 py-2 text-xs font-mono">
                </div>
                <div class="space-y-1">
                    <label for="ach-order" class="block text-xs text-[var(--text-secondary)]">Order</label>
                    <input type="number" id="ach-order" name="sort_order" value="0" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="space-y-1">
                <label for="ach-url" class="block text-xs text-[var(--text-secondary)]">Credential URL (optional)</label>
                <input type="url" id="ach-url" name="credential_url" class="field-input w-full rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="space-y-1">
                <label for="ach-desc" class="block text-xs text-[var(--text-secondary)]">Description</label>
                <textarea id="ach-desc" name="description" rows="3" required class="field-input w-full rounded-lg px-3 py-2 text-xs"></textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-xs">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Active</span>
            </label>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                Add Achievement
            </button>
        </form>

        <div class="lg:col-span-8 space-y-4">
            @foreach($achievements as $ach)
                <div class="surface-card rounded-xl p-5 space-y-3">
                    <form action="{{ route('admin.achievements.update', $ach) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="title" value="{{ $ach->title }}" required class="field-input rounded-lg px-3 py-2 text-sm font-semibold">
                            <select name="category" class="field-input rounded-lg px-3 py-2 text-xs">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" @selected($ach->category === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <input type="text" name="issuer_or_org" value="{{ $ach->issuer_or_org }}" placeholder="Issuer" class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="text" name="date_label" value="{{ $ach->date_label }}" placeholder="Date" class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="text" name="icon" value="{{ $ach->icon }}" required class="field-input rounded-lg px-3 py-1.5 text-xs font-mono">
                            <input type="number" name="sort_order" value="{{ $ach->sort_order }}" class="field-input rounded-lg px-3 py-1.5 text-xs">
                        </div>
                        <input type="url" name="credential_url" value="{{ $ach->credential_url }}" placeholder="Credential URL" class="field-input w-full rounded-lg px-3 py-1.5 text-xs">
                        <textarea name="description" rows="2" required class="field-input w-full rounded-lg px-3 py-2 text-xs">{{ $ach->description }}</textarea>
                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-xs">
                                <input type="checkbox" name="is_active" value="1" @checked($ach->is_active)>
                                <span>Active</span>
                            </label>
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Update</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.achievements.destroy', $ach) }}" method="POST" onsubmit="return confirm('Delete achievement?');" class="flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-400 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
