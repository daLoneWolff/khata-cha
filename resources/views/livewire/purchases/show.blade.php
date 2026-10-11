<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">Purchase #PUR-001</h1>
            <span class="badge-warning">Partially Paid</span>
        </div>
        <a href="{{ route('purchases.index') }}" class="btn-secondary">Back to Purchases</a>
    </div>

    <div class="bg-white border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 pt-5 pb-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Date</span>
            <span class="text-sm font-medium text-text-primary">1 Oct 2026</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Supplier</span>
            <span class="text-right"><span class="block text-sm font-medium text-text-primary">ABC Distributors</span><span class="block text-xs text-text-muted">9851000001</span></span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Due Date</span>
            <span class="text-sm font-medium text-danger">6 Oct 2026</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Status</span>
            <span class="badge-warning">Partially Paid</span>
        </div>
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-3">Items (3)</p>
            <div class="overflow-x-auto border border-border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-surface-2">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Qty</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">NOD-001</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Wai Wai Noodles</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">10</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">BOX</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">NPR 2,000.00</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary font-medium whitespace-nowrap">NPR 20,000.00</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">BIS-001</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Britannia Biscuits</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">60</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">PACK</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">NPR 100.00</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary font-medium whitespace-nowrap">NPR 6,000.00</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">SUG-001</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Sugar 1kg</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">32</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">KG</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">NPR 125.00</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary font-medium whitespace-nowrap">NPR 4,000.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Total</span>
            <span class="text-sm font-medium text-text-primary">NPR 30,000.00</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Paid</span>
            <span class="text-sm font-medium text-text-primary">NPR 10,000.00</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm font-semibold text-text-primary">Outstanding</span>
            <span class="text-sm font-semibold text-danger">NPR 20,000.00</span>
        </div>
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-2">Payments (1)</p>
            <div class="space-y-2">
                <div class="flex items-center justify-between text-sm bg-surface-2/70 rounded-lg px-4 py-2.5">
                    <span class="text-text-secondary">Cash · 1 Oct 2026</span>
                    <span class="font-medium text-text-primary">NPR 10,000.00</span>
                </div>
            </div>
        </div>
        <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-3 bg-surface-2/40">
            <a href="{{ route('suppliers.index') }}" class="btn-primary sm:w-auto w-full">Settle Payment</a>
        </div>
    </div>
</div>