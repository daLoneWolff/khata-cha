<div class="space-y-6" x-data="salesReturnForm()">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">New Sales Return</h1>
            <p class="text-text-secondary mt-1">Returned goods go back into stock and reduce the original sale's outstanding.</p>
        </div>
        <a href="{{ route('sales.returns.index') }}" class="btn-secondary">Back to Returns</a>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Original Sale</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Sale</label>
                <select x-model="selectedSale" @change="loadSale()" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="SALE-003">SALE-003 · Ramesh Thapa · NPR 12,000.00</option>
                    <option value="SALE-002">SALE-002 · Sita Devi · NPR 8,500.00</option>
                    <option value="SALE-004">SALE-004 · Anita Gurung · NPR 3,200.00</option>
                    <option value="SALE-005">SALE-005 · Walk-in Customer · NPR 4,500.00</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Customer</label>
                <select x-model="customer" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option>Walk-in Customer</option>
                    <option>Ramesh Thapa</option>
                    <option>Sita Devi</option>
                    <option>Hari Bahadur</option>
                    <option>Anita Gurung</option>
                </select>
                <p class="text-xs text-text-muted mt-1">Defaults to the selected sale's customer.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Return Date</label>
                <input type="date" value="2026-10-06" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Reason</label>
                <input type="text" placeholder="e.g. Damaged bottle" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Returned Items</h3>
        <p class="text-sm text-text-secondary mb-4">Tick the items the customer is returning. Prices come from the original sale and cannot be changed.</p>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="px-4 py-2 text-left w-10"><span class="sr-only">Select</span></th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Sold</th>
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
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap" x-text="item.sold + ' ' + item.unit"></td>
                            <td class="px-4 py-3">
                                <input type="number" x-model.number="item.qty" :disabled="!item.checked" min="1" :max="item.sold" class="w-24 px-2 py-1 border border-border rounded-lg text-sm disabled:opacity-40">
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
                    <p class="text-xs text-text-muted">Original sale total</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(saleTotal)"></p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Already returned</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR 0.00</p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">This return</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(returnTotal)"></p>
                </div>
                <div class="rounded-lg bg-success-bg/60 px-4 py-3">
                    <p class="text-xs text-text-muted">Stock impact</p>
                    <p class="text-base font-semibold text-success tabular-nums mt-0.5" x-text="stockImpact"></p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row xl:flex-col gap-2 xl:w-52 shrink-0 xl:justify-center">
                <a href="{{ route('sales.returns.index') }}" class="btn-primary w-full">Save Return</a>
                <a href="{{ route('sales.returns.index') }}" class="btn-secondary w-full">Cancel</a>
            </div>
        </div>
    </div>
</div>

<script>
function salesReturnForm() {
    const sales = {
        'SALE-003': { customer: 'Ramesh Thapa', total: 12000, items: [
            { code: 'OIL-001', name: 'Sunflower Oil 1L', sold: 20, unit: 'BOTTLE', price: 220, checked: true, qty: 2 },
            { code: 'WAT-001', name: 'Mineral Water 1L', sold: 50, unit: 'BOTTLE', price: 25, checked: false, qty: 1 },
            { code: 'SOAP-001', name: 'Dettol Soap 75g', sold: 30, unit: 'PCS', price: 45, checked: false, qty: 1 },
            { code: 'RIC-001', name: 'Basmati Rice 25kg', sold: 1, unit: 'BAG', price: 3200, checked: false, qty: 1 },
        ]},
        'SALE-002': { customer: 'Sita Devi', total: 8500, items: [
            { code: 'BIS-001', name: 'Britannia Biscuits', sold: 20, unit: 'PACK', price: 120, checked: true, qty: 4 },
            { code: 'TEA-001', name: 'Red Label Tea 250g', sold: 10, unit: 'PACK', price: 450, checked: false, qty: 1 },
            { code: 'SHAM-001', name: 'Dove Shampoo 180ml', sold: 5, unit: 'BOTTLE', price: 320, checked: false, qty: 1 },
        ]},
        'SALE-004': { customer: 'Anita Gurung', total: 3200, items: [
            { code: 'NOD-001', name: 'Wai Wai Noodles', sold: 8, unit: 'PCS', price: 200, checked: true, qty: 2 },
            { code: 'MIL-001', name: 'Milk 500ml', sold: 10, unit: 'PACK', price: 65, checked: false, qty: 1 },
            { code: 'SUG-001', name: 'Sugar 1kg', sold: 2, unit: 'KG', price: 140, checked: false, qty: 1 },
        ]},
        'SALE-005': { customer: 'Walk-in Customer', total: 4500, items: [
            { code: 'TEA-001', name: 'Red Label Tea 250g', sold: 5, unit: 'PACK', price: 450, checked: true, qty: 1 },
            { code: 'SHAM-001', name: 'Dove Shampoo 180ml', sold: 7, unit: 'BOTTLE', price: 320, checked: false, qty: 1 },
        ]},
    };
    return {
        sales,
        selectedSale: 'SALE-003',
        customer: 'Ramesh Thapa',
        items: JSON.parse(JSON.stringify(sales['SALE-003'].items)),
        get saleTotal() { return this.sales[this.selectedSale].total; },
        get returnTotal() { return this.items.reduce((s, i) => s + (i.checked ? Math.min(i.qty || 0, i.sold) * i.price : 0), 0); },
        get stockImpact() {
            const parts = this.items.filter(i => i.checked && (i.qty || 0) > 0).map(i => '+' + Math.min(i.qty, i.sold) + ' ' + i.unit);
            return parts.length ? parts.join(', ') : '—';
        },
        loadSale() {
            const s = this.sales[this.selectedSale];
            this.customer = s.customer;
            this.items = JSON.parse(JSON.stringify(s.items));
        },
        fmt(n) { return 'NPR ' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
    };
}
</script>