<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Purchase Returns</h1>
            <p class="text-text-secondary mt-1">Goods sent back to suppliers — removed from stock and adjusted against the original purchase.</p>
        </div>
        <a href="{{ route('purchases.returns.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            New Purchase Return
        </a>
    </div>

    <div class="bg-white border border-border rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Return #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Original Purchase</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Items Returned</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.returns.show', ['id' => 'PR-001']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.returns.show', ['id' => 'PR-001']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">PR-001</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-05</td>
                    <td class="px-4 py-3 text-sm text-primary">PUR-002</td>
                    <td class="px-4 py-3 text-sm text-text-primary">ABC Distributors</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Basmati Rice 25kg × 2 BAG</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 5,600.00</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.returns.show', ['id' => 'PR-002']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.returns.show', ['id' => 'PR-002']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">PR-002</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-04</td>
                    <td class="px-4 py-3 text-sm text-primary">PUR-003</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Sharma Wholesale</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Red Label Tea 250g × 6 PACK</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 2,400.00</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.returns.show', ['id' => 'PR-003']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.returns.show', ['id' => 'PR-003']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">PR-003</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-02</td>
                    <td class="px-4 py-3 text-sm text-primary">PUR-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">ABC Distributors</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Sugar 1kg × 10 KG</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 1,250.00</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>