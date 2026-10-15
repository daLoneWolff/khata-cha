<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Units</h1>
        <p class="text-text-secondary mt-1">Measuring units used as primary or secondary product units.</p>
    </div>

    @if (session('error'))
        <div class="bg-danger-bg/60 border border-danger/30 rounded-xl px-4 py-3">
            <p class="text-sm text-danger">{{ session('error') }}</p>
        </div>
    @endif
    @if (session('success'))
        <div class="bg-success-bg/60 border border-success/30 rounded-xl px-4 py-3">
            <p class="text-sm text-success">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-surface border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <form wire:submit="add" class="flex flex-col sm:flex-row gap-2">
                <input type="text" wire:model="newName" placeholder="New unit name... (e.g. Crate)" class="flex-1 px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                <button type="submit" class="btn-primary text-sm whitespace-nowrap">+ Add Unit</button>
            </form>
            @error('newName') <p class="text-sm text-danger mt-2">{{ $message }}</p> @enderror
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Used By</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($records as $record)
                    @php($usedBy = $record->primary_products_count + $record->secondary_products_count)
                    <tr class="hover:bg-surface-2">
                        <td class="px-4 py-3 text-sm font-medium text-text-primary">{{ $record->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $usedBy }} {{ $usedBy === 1 ? 'product' : 'products' }}</td>
                        <td class="px-4 py-3">
                            @if ($usedBy > 0)
                                <span class="badge-info">In use</span>
                            @else
                                <span class="text-sm text-text-muted">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end items-center gap-1">
                                <button type="button" wire:click="startEdit({{ $record->id }})" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit {{ $record->name }}" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                </button>
                                @if ($usedBy === 0)
                                    <span class="w-px h-5 bg-border"></span>
                                    <button type="button" wire:click="remove({{ $record->id }})" onclick="return confirm('Delete {{ addslashes($record->name) }}?')" class="p-1.5 rounded-lg hover:bg-danger-bg text-danger" aria-label="Delete {{ $record->name }}" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center">
                            <p class="text-base font-semibold text-text-primary">No units yet</p>
                            <p class="text-sm text-text-secondary mt-1">Add your first unit above.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($editingId)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/50" wire:click="cancelEdit"></div>
            <div class="relative bg-surface border border-border rounded-xl p-5 w-full max-w-sm space-y-3">
                <h3 class="text-base font-semibold text-text-primary">Edit Unit</h3>
                <input type="text" wire:model="editName" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                @error('editName') <p class="text-sm text-danger">{{ $message }}</p> @enderror
                <div class="flex gap-2">
                    <button type="button" wire:click="cancelEdit" class="btn-secondary flex-1 text-sm">Cancel</button>
                    <button type="button" wire:click="saveEdit" class="btn-primary flex-1 text-sm">Save</button>
                </div>
            </div>
        </div>
    @endif
</div>

