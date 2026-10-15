<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Purchases</h1>
        <a href="{{ route('purchases.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            New Purchase
        </a>
    </div>

    <div class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1 max-w-xl">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" wire:model.live="search" placeholder="Search purchases..." class="w-full pl-10 pr-4 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm text-text-secondary whitespace-nowrap">From</label>
            <input type="date" wire:model.live="from" class="px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm text-text-secondary whitespace-nowrap">To</label>
            <input type="date" wire:model.live="to" class="w-full sm:w-auto px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div class="bg-surface border border-border rounded-lg overflow-hidden table-card">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Purchase #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Paid</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($purchases as $purchase)
                    <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.show', ['id' => $purchase->id]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.show', ['id' => $purchase->id]) }}'}">
                        <td class="px-4 py-3 text-sm font-medium text-primary">{{ $purchase->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $purchase->supplier->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $purchase->due_date?->format('Y-m-d') ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">NPR {{ number_format($purchase->total, 2) }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">NPR {{ number_format($purchase->paid_amount, 2) }}</td>
                        <td class="px-4 py-3 text-sm {{ $purchase->outstanding_amount > 0 ? 'text-danger' : 'text-text-secondary' }}">NPR {{ number_format($purchase->outstanding_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center h-[40vh] align-middle">
                            <div class="relative inline-flex flex-col items-center justify-center px-8 py-6">
                                <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 h-[36vh] w-auto text-border/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                <p class="relative text-base font-semibold text-text-primary">No purchases yet</p>
                                <p class="relative text-sm text-text-secondary mt-1">Record your first purchase to see it here.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

