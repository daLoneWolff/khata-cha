<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">Sales Return #SR-001</h1>
            <span class="badge-info">Completed</span>
        </div>
        <a href="{{ route('sales.returns.index') }}" class="btn-secondary">Back to Returns</a>
    </div>

    <div class="bg-white border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 pt-5 pb-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Date</span>
            <span class="text-sm font-medium text-text-primary">5 Oct 2026</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Original Sale</span>
            <a href="{{ route('sales.show', ['id' => 'SALE-003']) }}" class="text-sm font-medium text-primary hover:underline">SALE-003</a>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Customer</span>
            <span class="text-right"><span class="block text-sm font-medium text-text-primary">Ramesh Thapa</span><span class="block text-xs text-text-muted">9841000001</span></span>
        </div>
        
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-3">Items Returned (1)</p>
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
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">OIL-001</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Sunflower Oil 1L</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">2</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">BOTTLE</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">NPR 220.00</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary font-medium whitespace-nowrap">NPR 440.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Reason</span>
            <span class="text-sm font-medium text-text-primary">Damaged bottle</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm font-semibold text-text-primary">Return Total</span>
            <span class="text-sm font-semibold text-text-primary">NPR 440.00</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Restocked</span>
            <span class="text-sm font-medium text-success">+2 BOTTLE Sunflower Oil 1L</span>
        </div>
        
    </div>
</div>