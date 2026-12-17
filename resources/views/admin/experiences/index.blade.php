<x-layouts.admin title="Manage Experience">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.experiences.store') }}" method="POST" class="lg:col-span-5 surface-card rounded-xl p-5 space-y-4">
            @csrf
            <h2 class="font-display font-bold text-sm">Add Experience</h2>
            <div class="space-y-1">
                <label for="exp-role" class="block text-xs text-[var(--text-secondary)]">Role / Position Title</label>
                <input type="text" id="exp-role" name="role_title" required placeholder="e.g. Chief Technology Officer (CTO)" class="field-input w-full rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="exp-org" class="block text-xs text-[var(--text-secondary)]">Organization</label>
                    <input type="text" id="exp-org" name="organization" required class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="space-y-1">
                    <label for="exp-type" class="block text-xs text-[var(--text-secondary)]">Type</label>
                    <input type="text" id="exp-type" name="employment_type" placeholder="Full-Time / Leadership" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="space-y-1">
                    <label for="exp-start" class="block text-xs text-[var(--text-secondary)]">Start</label>
                    <input type="text" id="exp-start" name="start_date" required placeholder="2024" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="space-y-1">
                    <label for="exp-end" class="block text-xs text-[var(--text-secondary)]">End</label>
                    <input type="text" id="exp-end" name="end_date" placeholder="2026" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="space-y-1">
                    <label for="exp-order" class="block text-xs text-[var(--text-secondary)]">Order</label>
                    <input type="number" id="exp-order" name="sort_order" value="0" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="exp-loc" class="block text-xs text-[var(--text-secondary)]">Location</label>
                    <input type="text" id="exp-loc" name="location" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="space-y-1">
                    <label for="exp-url" class="block text-xs text-[var(--text-secondary)]">Organization URL</label>
                    <input type="url" id="exp-url" name="organization_url" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="space-y-1">
                <label for="exp-sum" class="block text-xs text-[var(--text-secondary)]">Summary</label>
                <textarea id="exp-sum" name="summary" rows="2" class="field-input w-full rounded-lg px-3 py-2 text-xs"></textarea>
            </div>
            <div class="space-y-1">
                <label for="exp-resp" class="block text-xs text-[var(--text-secondary)]">Responsibilities (one per line)</label>
                <textarea id="exp-resp" name="responsibilities_text" rows="4" class="field-input w-full rounded-lg px-3 py-2 text-xs"></textarea>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_current" value="1"> Current</label>
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                Add Experience
            </button>
        </form>

        <div class="lg:col-span-7 space-y-4">
            @foreach($experiences as $exp)
                <div class="surface-card rounded-xl p-5 space-y-3">
                    <form action="{{ route('admin.experiences.update', $exp) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="role_title" value="{{ $exp->role_title }}" required class="field-input rounded-lg px-3 py-2 text-sm font-semibold">
                            <input type="text" name="organization" value="{{ $exp->organization }}" required class="field-input rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <input type="text" name="start_date" value="{{ $exp->start_date }}" required class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="text" name="end_date" value="{{ $exp->end_date }}" placeholder="End" class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="text" name="employment_type" value="{{ $exp->employment_type }}" placeholder="Type" class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="number" name="sort_order" value="{{ $exp->sort_order }}" class="field-input rounded-lg px-3 py-1.5 text-xs">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <input type="text" name="location" value="{{ $exp->location }}" placeholder="Location" class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="url" name="organization_url" value="{{ $exp->organization_url }}" placeholder="https://organization.com" class="field-input rounded-lg px-3 py-1.5 text-xs">
                        </div>
                        <textarea name="summary" rows="2" class="field-input w-full rounded-lg px-3 py-2 text-xs">{{ $exp->summary }}</textarea>
                        <textarea name="responsibilities_text" rows="4" class="field-input w-full rounded-lg px-3 py-2 text-xs">{{ implode("\n", $exp->responsibilities ?? []) }}</textarea>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4 text-xs">
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_current" value="1" @checked($exp->is_current)> Current</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" @checked($exp->is_active)> Active</label>
                            </div>
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Update</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.experiences.destroy', $exp) }}" method="POST" onsubmit="return confirm('Delete experience entry?');" class="flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-400 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
