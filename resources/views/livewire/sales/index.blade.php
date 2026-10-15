<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Sales</h1>
        <a href="{{ route('sales.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            New Sale
        </a>
    </div>

    <div class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1 max-w-xl">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" wire:model.live="search" placeholder="Search sales..." class="w-full pl-10 pr-4 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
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
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Sale #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Paid</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($sales as $sale)
                    <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => $sale->id]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => $sale->id]) }}'}">
                        <td class="px-4 py-3 text-sm font-medium text-primary">{{ $sale->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $sale->customer?->name ?? 'Walk-in' }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $sale->sale_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $sale->due_date?->format('Y-m-d') ?? '—' }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">NPR {{ number_format($sale->total, 2) }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">NPR {{ number_format($sale->paid_amount, 2) }}</td>
                        <td class="px-4 py-3 text-sm {{ $sale->outstanding_amount > 0 ? 'text-danger' : 'text-text-secondary' }}">NPR {{ number_format($sale->outstanding_amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center h-[40vh] align-middle">
                            <div class="relative inline-flex flex-col items-center justify-center px-8 py-6">
                                <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 h-[36vh] w-auto text-border/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                <p class="relative text-base font-semibold text-text-primary">No sales yet</p>
                                <p class="relative text-sm text-text-secondary mt-1">Record your first sale to see it here.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

