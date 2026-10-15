<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Purchase Report</h1>
            <p class="text-text-secondary mt-1">Purchase totals, payments, and outstanding for the selected period.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('purchases-report-table', 'purchases-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="bg-surface border border-border rounded-xl p-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">From</label>
                <input type="date" wire:model.live="from" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">To</label>
                <input type="date" wire:model.live="to" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Supplier</label>
                <select wire:model.live="supplier_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    <option value="">All Suppliers</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Status</label>
                <select wire:model.live="status" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    <option value="">All Statuses</option>
                    <option value="paid">Paid</option>
                    <option value="partially_paid">Partially Paid</option>
                    <option value="unpaid">Unpaid</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Gross Purchases</p>
            <p class="text-2xl font-bold text-text-primary mt-1">NPR {{ number_format($gross, 2) }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Purchase Returns</p>
            <p class="text-2xl font-bold text-warning mt-1">NPR {{ number_format($returns, 2) }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Net Purchases</p>
            <p class="text-2xl font-bold text-success mt-1">NPR {{ number_format($net, 2) }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Outstanding Due</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR {{ number_format($outstanding, 2) }}</p>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl overflow-hidden">
        <table id="purchases-report-table" class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Purchase #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Original Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Paid</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Returns</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($purchases as $purchase)
                    @php($balance = $purchase->currentOutstanding())
                    <tr class="hover:bg-surface-2 cursor-pointer" onclick="window.location.href='{{ route('purchases.show', ['id' => $purchase->id]) }}'">
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $purchase->purchase_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-primary">{{ $purchase->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $purchase->supplier->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">NPR {{ number_format($purchase->total, 2) }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">NPR {{ number_format($purchase->grossPaid(), 2) }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">NPR {{ number_format($purchase->returnsTotal(), 2) }}</td>
                        <td class="px-4 py-3 text-sm {{ $balance > 0 ? 'text-danger' : 'text-text-secondary' }}">NPR {{ number_format($balance, 2) }}</td>
                        <td class="px-4 py-3"><span class="{{ $purchase->liveStatusBadge() }}">{{ $purchase->liveStatusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-sm text-text-muted">No purchases in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="text-xs text-text-muted">Original Total never changes. Paid is all receipts before refunds, Returns is goods taken back, Outstanding is live. Net purchases = Gross − Returns; Outstanding is current, not period-bound. See each purchase for the full breakdown.</p>
</div>

