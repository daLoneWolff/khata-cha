<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-text-primary">{{ $supplier->name }}</h1>
                @if ($hasOverdue)
                    <span class="badge-danger">Overdue</span>
                @elseif ($outstanding > 0)
                    <span class="badge-warning">Due</span>
                @else
                    <span class="badge-success">No Due</span>
                @endif
            </div>
            <p class="text-sm text-text-muted mt-1">{{ $supplier->phone }}</p>
        </div>
        <a href="{{ route('suppliers.index') }}" class="btn-secondary">Back to Suppliers</a>
    </div>

    <div class="bg-surface border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 py-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Gross Purchases</p>
                <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($grossPurchases, 2) }}</p>
            </div>
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Net Purchases</p>
                <p class="text-base font-semibold text-success tabular-nums mt-0.5">NPR {{ number_format($netPurchases, 2) }}</p>
            </div>
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Total Paid</p>
                <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($totalPaid, 2) }}</p>
            </div>
            <div class="rounded-lg {{ $outstanding > 0 ? 'bg-warning-bg/60' : 'bg-surface-2/70' }} px-4 py-3">
                <p class="text-xs text-text-muted">Outstanding Balance</p>
                <p class="text-base font-semibold {{ $outstanding > 0 ? 'text-warning' : 'text-text-primary' }} tabular-nums mt-0.5">NPR {{ number_format($outstanding, 2) }}</p>
            </div>
        </div>
        @if ($supplier->address || $supplier->note)
            <div class="px-5 py-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                @if ($supplier->address)
                    <div>
                        <p class="text-xs text-text-muted">Address</p>
                        <p class="text-sm text-text-primary mt-0.5">{{ $supplier->address }}</p>
                    </div>
                @endif
                @if ($supplier->note)
                    <div>
                        <p class="text-xs text-text-muted">Note</p>
                        <p class="text-sm text-text-primary mt-0.5">{{ $supplier->note }}</p>
                    </div>
                @endif
            </div>
        @endif
        <div class="px-5 py-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <p class="text-sm text-text-secondary">Purchase history ({{ $purchases->count() }}) — newest first.</p>
                <a href="{{ route('suppliers.payment', ['id' => $supplier->id]) }}" class="btn-primary text-sm">Settle Payment</a>
            </div>
            @if ($purchases->count())
                <div class="overflow-x-auto border border-border rounded-lg overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-surface-2">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Reference</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Paid</th>
                                <th class="px-4 py-2 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                                <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($purchases as $purchase)
                                <tr class="hover:bg-surface-2 cursor-pointer" onclick="window.location.href='{{ route('purchases.show', ['id' => $purchase->id]) }}'">
                                    <td class="px-4 py-2.5 text-sm font-medium text-primary whitespace-nowrap">{{ $purchase->reference }}</td>
                                    <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">{{ $purchase->purchase_date->format('j M Y') }}</td>
                                    <td class="px-4 py-2.5 text-sm text-text-primary text-right tabular-nums whitespace-nowrap">NPR {{ number_format($purchase->total, 2) }}</td>
                                    <td class="px-4 py-2.5 text-sm text-success text-right tabular-nums whitespace-nowrap">NPR {{ number_format($purchase->paidToDate(), 2) }}</td>
                                    <td class="px-4 py-2.5 text-sm text-right tabular-nums whitespace-nowrap {{ $purchase->currentOutstanding() > 0 ? 'text-danger' : 'text-text-secondary' }}">NPR {{ number_format($purchase->currentOutstanding(), 2) }}</td>
                                    <td class="px-4 py-2.5"><span class="{{ $purchase->liveStatusBadge() }}">{{ $purchase->liveStatusLabel() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="border border-dashed border-border rounded-lg px-4 py-8 text-center">
                    <p class="text-sm font-medium text-text-primary">No purchases yet</p>
                    <p class="text-sm text-text-secondary mt-1">Purchases from {{ $supplier->name }} will appear here once purchases are recorded.</p>
                </div>
            @endif
        </div>
    </div>
</div>

