<x-layouts.admin title="Manage Services">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <form action="{{ route('admin.services.store') }}" method="POST" class="lg:col-span-4 surface-card rounded-xl p-5 space-y-4">
            @csrf
            <h2 class="font-display font-bold text-sm">Add New Service</h2>
            <div class="space-y-1">
                <label for="srv-title" class="block text-xs text-[var(--text-secondary)]">Service Title</label>
                <input type="text" id="srv-title" name="title" required class="field-input w-full rounded-lg px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label for="srv-icon" class="block text-xs text-[var(--text-secondary)]">Lucide Icon</label>
                    <input type="text" id="srv-icon" name="icon" value="code-2" required class="field-input w-full rounded-lg px-3 py-2 text-xs font-mono">
                </div>
                <div class="space-y-1">
                    <label for="srv-order" class="block text-xs text-[var(--text-secondary)]">Order</label>
                    <input type="number" id="srv-order" name="sort_order" value="0" class="field-input w-full rounded-lg px-3 py-2 text-xs">
                </div>
            </div>
            <div class="space-y-1">
                <label for="srv-desc" class="block text-xs text-[var(--text-secondary)]">Description</label>
                <textarea id="srv-desc" name="short_description" rows="3" required class="field-input w-full rounded-lg px-3 py-2 text-sm"></textarea>
            </div>
            <div class="space-y-1">
                <label for="srv-deliv" class="block text-xs text-[var(--text-secondary)]">Deliverables (one per line)</label>
                <textarea id="srv-deliv" name="deliverables_text" rows="3" class="field-input w-full rounded-lg px-3 py-2 text-xs"></textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-xs">
                <input type="checkbox" name="is_active" value="1" checked>
                <span>Active</span>
            </label>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold cursor-pointer">
                Create Service
            </button>
        </form>

        <div class="lg:col-span-8 space-y-4">
            @foreach($services as $service)
                <div class="surface-card rounded-xl p-5 space-y-3">
                    <form action="{{ route('admin.services.update', $service) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <input type="text" name="title" value="{{ $service->title }}" required class="sm:col-span-2 field-input rounded-lg px-3 py-2 text-sm font-semibold">
                            <input type="text" name="icon" value="{{ $service->icon }}" required class="field-input rounded-lg px-3 py-2 text-xs font-mono">
                            <input type="number" name="sort_order" value="{{ $service->sort_order }}" class="field-input rounded-lg px-3 py-2 text-xs">
                        </div>
                        <textarea name="short_description" rows="2" required class="field-input w-full rounded-lg px-3 py-2 text-xs">{{ $service->short_description }}</textarea>
                        <textarea name="deliverables_text" rows="2" placeholder="Deliverables (one per line)" class="field-input w-full rounded-lg px-3 py-2 text-xs">{{ implode("\n", $service->deliverables ?? []) }}</textarea>
                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-xs">
                                <input type="checkbox" name="is_active" value="1" @checked($service->is_active)>
                                <span>Active</span>
                            </label>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">Update</button>
                            </div>
                        </div>
                    </form>
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service?');" class="flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-400 hover:underline cursor-pointer">Delete Service</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
