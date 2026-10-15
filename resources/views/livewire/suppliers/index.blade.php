<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Suppliers</h1>
        <a href="{{ route('suppliers.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Supplier
        </a>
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

    <div class="relative max-w-xl">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
        <input type="text" wire:model.live="search" placeholder="Search suppliers..." class="w-full pl-10 pr-4 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
    </div>

    <div id="supplier-table" class="bg-surface border border-border rounded-lg overflow-hidden table-card">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Phone</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($suppliers as $supplier)
                    <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('suppliers.show', ['id' => $supplier->id]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('suppliers.show', ['id' => $supplier->id]) }}'}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-primary-light text-primary flex items-center justify-center text-xs font-semibold shrink-0 overflow-hidden">
                                    @if ($supplier->image_path)
                                        <img src="{{ asset('storage/' . $supplier->image_path) }}" alt="{{ $supplier->name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ $supplier->initials() }}
                                    @endif
                                </div>
                                <span class="text-sm font-medium text-text-primary">{{ $supplier->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $supplier->phone }}</td>
                        <td class="px-4 py-3 text-sm font-medium {{ $supplier->payableOutstanding() > 0 ? 'text-danger' : 'text-success' }}">NPR {{ number_format($supplier->payableOutstanding(), 2) }}</td>
                        <td class="px-4 py-3">
                            @if ($supplier->dueStatus() === 'overdue')
                                <span class="badge-danger">Overdue</span>
                            @elseif ($supplier->dueStatus() === 'due')
                                <span class="badge-warning">Due</span>
                            @else
                                <span class="badge-success">No Due</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <details class="relative" onclick="event.stopPropagation()">
                                    <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                    </summary>
                                    <div class="absolute right-0 top-full mt-1 w-40 bg-surface border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                        <a href="{{ route('suppliers.edit', ['id' => $supplier->id]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                            <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                            Edit
                                        </a>
                                        <button type="button" wire:click="destroy({{ $supplier->id }})" onclick="event.stopPropagation(); return confirm('Delete {{ addslashes($supplier->name) }}?')" class="flex items-center gap-2 w-full px-3 py-2 text-sm text-danger hover:bg-danger-bg/50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            Delete
                                        </button>
                                    </div>
                                </details>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center h-[40vh] align-middle">
                            <div class="relative inline-flex flex-col items-center justify-center px-8 py-6">
                                <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 h-[36vh] w-auto text-border/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                <p class="relative text-base font-semibold text-text-primary">No suppliers yet</p>
                                <p class="relative text-sm text-text-secondary mt-1">Add your first supplier to track purchases on credit.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <script>
    (function () {
        var scope = document.getElementById('supplier-table');
        if (!scope) return;
        scope.querySelectorAll('details').forEach(function (d) {
            d.addEventListener('toggle', function () {
                if (d.open) scope.querySelectorAll('details[open]').forEach(function (o) { if (o !== d) o.open = false; });
            });
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('#supplier-table details')) scope.querySelectorAll('details[open]').forEach(function (o) { o.open = false; });
        });
    })();
    </script>
</div>

