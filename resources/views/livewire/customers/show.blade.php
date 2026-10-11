<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-text-primary">Ramesh Thapa</h1>
                <span class="badge-danger">Overdue</span>
            </div>
            <p class="text-sm text-text-muted mt-1">9841000001</p>
        </div>
        <a href="{{ route('customers.index') }}" class="btn-secondary">Back to Customers</a>
    </div>

    <div class="bg-white border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 py-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Total Sales</p>
                <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR 24,500.00</p>
            </div>
            <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                <p class="text-xs text-text-muted">Total Paid</p>
                <p class="text-base font-semibold text-success tabular-nums mt-0.5">NPR 9,500.00</p>
            </div>
            <div class="rounded-lg bg-danger-bg/60 px-4 py-3">
                <p class="text-xs text-text-muted">Outstanding Balance</p>
                <p class="text-base font-semibold text-danger tabular-nums mt-0.5">NPR 15,000.00</p>
            </div>
        </div>
        <div class="px-5 py-4 grid grid-cols-2 gap-3">
            <div class="rounded-lg bg-warning-bg/60 px-4 py-3">
                <p class="text-xs text-text-muted">Due</p>
                <p class="text-base font-semibold text-warning tabular-nums mt-0.5">NPR 10,000.00</p>
            </div>
            <div class="rounded-lg bg-danger-bg/60 px-4 py-3">
                <p class="text-xs text-text-muted">Overdue</p>
                <p class="text-base font-semibold text-danger tabular-nums mt-0.5">NPR 5,000.00</p>
            </div>
        </div>
        <div class="px-5 py-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <p class="text-sm text-text-secondary">Sales history (3) — newest first. Full payment history lives under Payment In.</p>
                <a href="{{ route('customers.payment', ['id' => 1]) }}" class="btn-primary text-sm">Settle Payment</a>
            </div>
            <div class="overflow-x-auto border border-border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-surface-2">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Reference</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Payments</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr>
                            <td class="px-4 py-2.5 text-sm font-medium text-primary whitespace-nowrap">SALE-003</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">3 Oct 2026</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary text-right tabular-nums whitespace-nowrap">NPR 12,000.00</td>
                            <td class="px-4 py-2.5 text-sm text-success text-right tabular-nums whitespace-nowrap">NPR 2,000.00</td>
                            <td class="px-4 py-2.5"><span class="badge-warning">Due</span></td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 text-sm font-medium text-primary whitespace-nowrap">SALE-001</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">1 Oct 2026</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary text-right tabular-nums whitespace-nowrap">NPR 8,000.00</td>
                            <td class="px-4 py-2.5 text-sm text-success text-right tabular-nums whitespace-nowrap">NPR 3,000.00</td>
                            <td class="px-4 py-2.5"><span class="badge-danger">Overdue</span></td>
                        </tr>
                        <tr class="bg-surface-2/40">
                            <td class="px-4 py-2.5 text-sm font-medium text-text-secondary whitespace-nowrap">SALE-000</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">28 Sep 2026</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary text-right tabular-nums whitespace-nowrap">NPR 4,500.00</td>
                            <td class="px-4 py-2.5 text-sm text-success text-right tabular-nums whitespace-nowrap">NPR 4,500.00</td>
                            <td class="px-4 py-2.5"><span class="badge-success">Paid</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-text-muted mt-3">Outstanding per sale is Total minus Payments — settled in full on the Settle form.</p>
        </div>
    </div>
</div>