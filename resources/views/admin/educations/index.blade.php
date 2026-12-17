<x-layouts.admin title="Manage Education">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.educations.store') }}" method="POST" class="lg:col-span-5 surface-card rounded-xl p-5 space-y-4">
            @csrf
            <h2 class="font-display font-bold text-sm">Add Education</h2>
            <div class="space-y-1">
                <label for="edu-deg" class="block text-xs text-[var(--text-secondary)]">Degree</label>
                <input type="text" id="edu-deg" name="degree" required class="field-input w-full rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="space-y-1">
                <label for="edu-inst" class="block text-xs text-[var(--text-secondary)]">Institution</label>
                <input type="text" id="edu-inst" name="institution" required class="field-input w-full rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="space-y-1">
                    <label for="edu-start" class="block text-xs text-[var(--text-secondary)]">Start Year</label>
                    <input type="text" id="edu-start" name="start_year" required placeholder="2024" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="space-y-1">
                    <label for="edu-end" class="block text-xs text-[var(--text-secondary)]">End Year</label>
                    <input type="text" id="edu-end" name="end_year" placeholder="Present" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
                <div class="space-y-1">
                    <label for="edu-cgpa" class="block text-xs text-[var(--text-secondary)]">CGPA</label>
                    <input type="text" id="edu-cgpa" name="cgpa" placeholder="3.50 / 4.00" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="space-y-1">
                <label for="edu-loc" class="block text-xs text-[var(--text-secondary)]">Location</label>
                <input type="text" id="edu-loc" name="location" class="field-input w-full rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="space-y-1">
                <label for="edu-desc" class="block text-xs text-[var(--text-secondary)]">Description</label>
                <textarea id="edu-desc" name="description" rows="2" class="field-input w-full rounded-lg px-3 py-2 text-xs"></textarea>
            </div>
            <div class="space-y-1">
                <label for="edu-cw" class="block text-xs text-[var(--text-secondary)]">Key Coursework (comma or line separated)</label>
                <input type="text" id="edu-cw" name="coursework_text" class="field-input w-full rounded-lg px-3 py-2 text-xs">
            </div>
            <div class="flex items-center gap-4 text-xs">
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_current" value="1" checked> Current</label>
                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" checked> Active</label>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                Add Education
            </button>
        </form>

        <div class="lg:col-span-7 space-y-4">
            @foreach($educations as $edu)
                <div class="surface-card rounded-xl p-5 space-y-3">
                    <form action="{{ route('admin.educations.update', $edu) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <input type="text" name="degree" value="{{ $edu->degree }}" required class="field-input w-full rounded-lg px-3 py-2 text-sm font-semibold">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="institution" value="{{ $edu->institution }}" required class="field-input rounded-lg px-3 py-2 text-sm">
                            <input type="text" name="location" value="{{ $edu->location }}" placeholder="Location" class="field-input rounded-lg px-3 py-2 text-xs">
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            <input type="text" name="start_year" value="{{ $edu->start_year }}" required class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="text" name="end_year" value="{{ $edu->end_year }}" class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="text" name="cgpa" value="{{ $edu->cgpa }}" placeholder="CGPA" class="field-input rounded-lg px-3 py-1.5 text-xs">
                            <input type="number" name="sort_order" value="{{ $edu->sort_order }}" class="field-input rounded-lg px-3 py-1.5 text-xs">
                        </div>
                        <textarea name="description" rows="2" class="field-input w-full rounded-lg px-3 py-2 text-xs">{{ $edu->description }}</textarea>
                        <input type="text" name="coursework_text" value="{{ implode(', ', $edu->coursework ?? []) }}" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4 text-xs">
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_current" value="1" @checked($edu->is_current)> Current</label>
                                <label class="inline-flex items-center gap-1.5"><input type="checkbox" name="is_active" value="1" @checked($edu->is_active)> Active</label>
                            </div>
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Update</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.educations.destroy', $edu) }}" method="POST" onsubmit="return confirm('Delete education entry?');" class="flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-400 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
