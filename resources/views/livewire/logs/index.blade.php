<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Logs</h1>
            <p class="text-text-secondary mt-1">Every transaction across sales, purchases, payments, expenses, and returns — newest first.</p>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl p-4">
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Type</label>
                <select wire:model.live="type" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    <option value="">All Types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">From</label>
                <input type="date" wire:model.live="from" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">To</label>
                <input type="date" wire:model.live="to" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
            </div>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl overflow-hidden table-card">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Reference</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Party / Detail</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Amount</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($items as $item)
                    <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ $item['url'] }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ $item['url'] }}'}">
                        <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap">{{ $item['date'] }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $item['type'] }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-primary whitespace-nowrap">{{ $item['ref'] }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $item['party'] }}</td>
                        <td class="px-4 py-3 text-sm font-medium whitespace-nowrap {{ $item['negative'] ? 'text-danger' : 'text-success' }}">{{ $item['negative'] ? '−' : '+' }}NPR {{ number_format($item['amount'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center h-[40vh] align-middle">
                            <div class="relative inline-flex flex-col items-center justify-center px-8 py-6">
                                <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 h-[36vh] w-auto text-border/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                <p class="relative text-base font-semibold text-text-primary">No transactions yet</p>
                                <p class="relative text-sm text-text-secondary mt-1">Record your first sale, purchase, or expense to see it here.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

