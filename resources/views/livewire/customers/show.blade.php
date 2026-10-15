<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-text-primary">{{ $customer->name }}</h1>
                @if ($hasOverdue)
                    <span class="badge-danger">Overdue</span>
                @elseif ($outstanding > 0)
                    <span class="badge-warning">Due</span>
                @else
                    <span class="badge-success">No Due</span>
                @endif
            </div>
            <p class="text-sm text-text-muted mt-1">{{ $customer->phone }}</p>
        </div>
        <a href="{{ route('customers.index') }}" class="btn-secondary">Back to Customers</a>
    </div>

    <div class="bg-surface border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 py-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Gross Sales</p>
                <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($grossSales, 2) }}</p>
            </div>
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Net Sales</p>
                <p class="text-base font-semibold text-success tabular-nums mt-0.5">NPR {{ number_format($netSales, 2) }}</p>
            </div>
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Total Paid</p>
                <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($totalPaid, 2) }}</p>
            </div>
            <div class="rounded-lg {{ $outstanding > 0 ? 'bg-danger-bg/60' : 'bg-surface-2/70' }} px-4 py-3">
                <p class="text-xs text-text-muted">Outstanding Balance</p>
                <p class="text-base font-semibold {{ $outstanding > 0 ? 'text-danger' : 'text-text-primary' }} tabular-nums mt-0.5">NPR {{ number_format($outstanding, 2) }}</p>
            </div>
        </div>
        @if ($customer->address || $customer->note)
            <div class="px-5 py-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                @if ($customer->address)
                    <div>
                        <p class="text-xs text-text-muted">Address</p>
                        <p class="text-sm text-text-primary mt-0.5">{{ $customer->address }}</p>
                    </div>
                @endif
                @if ($customer->note)
                    <div>
                        <p class="text-xs text-text-muted">Note</p>
                        <p class="text-sm text-text-primary mt-0.5">{{ $customer->note }}</p>
                    </div>
                @endif
            </div>
        @endif
        <div class="px-5 py-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <p class="text-sm text-text-secondary">Sales history ({{ $sales->count() }}) — newest first.</p>
                <a href="{{ route('customers.payment', ['id' => $customer->id]) }}" class="btn-primary text-sm">Settle Payment</a>
            </div>
            @if ($sales->count())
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
                            @foreach ($sales as $sale)
                                <tr class="hover:bg-surface-2 cursor-pointer" onclick="window.location.href='{{ route('sales.show', ['id' => $sale->id]) }}'">
                                    <td class="px-4 py-2.5 text-sm font-medium text-primary whitespace-nowrap">{{ $sale->reference }}</td>
                                    <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">{{ $sale->sale_date->format('j M Y') }}</td>
                                    <td class="px-4 py-2.5 text-sm text-text-primary text-right tabular-nums whitespace-nowrap">NPR {{ number_format($sale->total, 2) }}</td>
                                    <td class="px-4 py-2.5 text-sm text-success text-right tabular-nums whitespace-nowrap">NPR {{ number_format($sale->paidToDate(), 2) }}</td>
                                    <td class="px-4 py-2.5 text-sm text-right tabular-nums whitespace-nowrap {{ $sale->currentOutstanding() > 0 ? 'text-danger' : 'text-text-secondary' }}">NPR {{ number_format($sale->currentOutstanding(), 2) }}</td>
                                    <td class="px-4 py-2.5"><span class="{{ $sale->liveStatusBadge() }}">{{ $sale->liveStatusLabel() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="border border-dashed border-border rounded-lg px-4 py-8 text-center">
                    <p class="text-sm font-medium text-text-primary">No sales yet</p>
                    <p class="text-sm text-text-secondary mt-1">Credit and cash sales for {{ $customer->name }} will appear here once sales are recorded.</p>
                </div>
            @endif
        </div>
    </div>
</div>

