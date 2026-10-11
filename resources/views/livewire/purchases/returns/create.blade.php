<div class="space-y-6" x-data="purchaseReturnForm()">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">New Purchase Return</h1>
            <p class="text-text-secondary mt-1">Returned goods leave stock and reduce the original purchase's outstanding.</p>
        </div>
        <a href="{{ route('purchases.returns.index') }}" class="btn-secondary">Back to Returns</a>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Original Purchase</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Purchase</label>
                <select x-model="selectedPurchase" @change="loadPurchase()" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="PUR-001">PUR-001 · ABC Distributors · NPR 30,000.00</option>
                    <option value="PUR-002">PUR-002 · ABC Distributors · NPR 30,000.00</option>
                    <option value="PUR-003">PUR-003 · Sharma Wholesale · NPR 12,000.00</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Supplier</label>
                <select x-model="supplier" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option>ABC Distributors</option>
                    <option>Sharma Wholesale</option>
                    <option>Everest Trading</option>
                </select>
                <p class="text-xs text-text-muted mt-1">Defaults to the selected purchase's supplier.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Return Date</label>
                <input type="date" value="2026-10-06" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Reason</label>
                <input type="text" placeholder="e.g. Expired batch" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Returned Items</h3>
        <p class="text-sm text-text-secondary mb-4">Tick the items being sent back. Prices come from the original purchase — stock can never go below zero.</p>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="px-4 py-2 text-left w-10"><span class="sr-only">Select</span></th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Bought</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Return Qty</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <template x-for="(item, i) in items" :key="item.code">
                        <tr :class="{ 'bg-surface-2/50': !item.checked }">
                            <td class="px-4 py-3"><input type="checkbox" x-model="item.checked" class="w-4 h-4 rounded border-border text-primary focus:ring-primary"></td>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap" x-text="item.code"></td>
                            <td class="px-4 py-3 text-sm text-text-primary" x-text="item.name"></td>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap" x-text="item.bought + ' ' + item.unit"></td>
                            <td class="px-4 py-3">
                                <input type="number" x-model.number="item.qty" :disabled="!item.checked" min="1" :max="item.bought" class="w-24 px-2 py-1 border border-border rounded-lg text-sm disabled:opacity-40">
                            </td>
                            <td class="px-4 py-3 text-sm text-text-secondary" x-text="item.unit"></td>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap" x-text="fmt(item.price)"></td>
                            <td class="px-4 py-3 text-sm text-text-primary font-medium whitespace-nowrap" x-text="fmt(item.checked ? item.qty * item.price : 0)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Return Summary</h3>
        <div class="flex flex-col xl:flex-row gap-4">
            <div class="flex-1 grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Original purchase total</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(purchaseTotal)"></p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Already returned</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR 0.00</p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">This return</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(returnTotal)"></p>
                </div>
                <div class="rounded-lg bg-warning-bg/60 px-4 py-3">
                    <p class="text-xs text-text-muted">Stock impact</p>
                    <p class="text-base font-semibold text-warning tabular-nums mt-0.5" x-text="stockImpact"></p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row xl:flex-col gap-2 xl:w-52 shrink-0 xl:justify-center">
                <a href="{{ route('purchases.returns.index') }}" class="btn-primary w-full">Save Return</a>
                <a href="{{ route('purchases.returns.index') }}" class="btn-secondary w-full">Cancel</a>
            </div>
        </div>
    </div>
</div>

<script>
function purchaseReturnForm() {
    const purchases = {
        'PUR-001': { supplier: 'ABC Distributors', total: 30000, items: [
            { code: 'NOD-001', name: 'Wai Wai Noodles', bought: 10, unit: 'BOX', price: 2000, checked: true, qty: 2 },
            { code: 'BIS-001', name: 'Britannia Biscuits', bought: 60, unit: 'PACK', price: 100, checked: false, qty: 1 },
            { code: 'SUG-001', name: 'Sugar 1kg', bought: 32, unit: 'KG', price: 125, checked: false, qty: 1 },
        ]},
        'PUR-002': { supplier: 'ABC Distributors', total: 30000, items: [
            { code: 'RIC-001', name: 'Basmati Rice 25kg', bought: 10, unit: 'BAG', price: 2800, checked: true, qty: 2 },
            { code: 'SUG-001', name: 'Sugar 1kg', bought: 16, unit: 'KG', price: 125, checked: false, qty: 1 },
        ]},
        'PUR-003': { supplier: 'Sharma Wholesale', total: 12000, items: [
            { code: 'TEA-001', name: 'Red Label Tea 250g', bought: 25, unit: 'PACK', price: 400, checked: true, qty: 6 },
            { code: 'SHAM-001', name: 'Dove Shampoo 180ml', bought: 5, unit: 'BOTTLE', price: 280, checked: false, qty: 1 },
            { code: 'BIS-001', name: 'Britannia Biscuits', bought: 6, unit: 'PACK', price: 100, checked: false, qty: 1 },
        ]},
    };
    return {
        purchases,
        selectedPurchase: 'PUR-001',
        supplier: 'ABC Distributors',
        items: JSON.parse(JSON.stringify(purchases['PUR-001'].items)),
        get purchaseTotal() { return this.purchases[this.selectedPurchase].total; },
        get returnTotal() { return this.items.reduce((s, i) => s + (i.checked ? Math.min(i.qty || 0, i.bought) * i.price : 0), 0); },
        get stockImpact() {
            const parts = this.items.filter(i => i.checked && (i.qty || 0) > 0).map(i => '−' + Math.min(i.qty, i.bought) + ' ' + i.unit);
            return parts.length ? parts.join(', ') : '—';
        },
        loadPurchase() {
            const p = this.purchases[this.selectedPurchase];
            this.supplier = p.supplier;
            this.items = JSON.parse(JSON.stringify(p.items));
        },
        fmt(n) { return 'NPR ' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
    };
}
</script>