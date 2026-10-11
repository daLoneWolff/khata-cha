<div class="space-y-6" x-data="newSaleForm()">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">New Sale</h1>
            <p class="text-text-secondary mt-1">Walk-in cash sales need no customer. Credit or partially paid sales do.</p>
        </div>
        <a href="{{ route('sales.index') }}" class="btn-secondary">Back to Sales</a>
    </div>

    <div x-show="errors.length" x-cloak class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
        <p class="text-sm font-semibold text-danger mb-1">Unable to complete sale.</p>
        <ul class="list-disc list-inside text-sm text-danger">
            <template x-for="e in errors" :key="e"><li x-text="e"></li></template>
        </ul>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Customer</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Customer</label>
                <select x-model="customer" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option>Walk-in Customer</option>
                    <option>Ramesh Thapa</option>
                    <option>Sita Devi</option>
                    <option>Hari Bahadur</option>
                    <option>Anita Gurung</option>
                </select>
                <p class="text-xs text-text-muted mt-1" x-show="outstanding > 0">A customer is required for a credit or partially paid sale.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Sale Date</label>
                <input type="date" value="2026-10-06" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Sale Items</h3>
        <p class="text-sm text-text-secondary mb-4">Search by item name or code. Selling price is prefilled — you may change it for this sale.</p>
        <div class="relative mb-4 max-w-xl">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" x-model="search" @focus="searchOpen = true" placeholder="Search product..." class="w-full pl-10 pr-4 py-2 bg-surface-2 border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
            <div x-show="searchOpen && filteredProducts.length" x-cloak @click.outside="searchOpen = false" class="absolute top-full left-0 right-0 mt-1 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20 max-h-64 overflow-y-auto">
                <template x-for="p in filteredProducts" :key="p.code">
                    <button type="button" @click="addItem(p)" class="w-full flex items-center justify-between px-4 py-2.5 hover:bg-surface-2 text-left">
                        <span><span class="text-sm font-medium text-text-primary" x-text="p.name"></span> <span class="text-xs text-text-muted" x-text="p.code"></span></span>
                        <span class="text-xs text-text-secondary" x-text="'Stock: ' + p.stock + ' ' + p.unit"></span>
                    </button>
                </template>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Qty</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                        <th class="px-4 py-2 w-16"><span class="sr-only">Remove</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <template x-for="(line, i) in lines" :key="line.code">
                        <tr>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap" x-text="line.code"></td>
                            <td class="px-4 py-3">
                                <p class="text-sm font-medium text-text-primary" x-text="line.name"></p>
                                <p class="text-xs" :class="line.ok ? 'text-text-muted' : 'text-danger'" x-text="line.stockNote"></p>
                            </td>
                            <td class="px-4 py-3"><input type="number" x-model.number="line.qty" @input="recalc(line)" min="0.0001" step="any" class="w-24 px-2 py-1 border border-border rounded-lg text-sm"></td>
                            <td class="px-4 py-3">
                                <select x-model="line.unit" @change="unitChanged(line)" class="px-2 py-1 border border-border rounded-lg text-sm">
                                    <option x-text="line.product.unit"></option>
                                    <template x-if="line.product.secUnit"><option x-text="line.product.secUnit"></option></template>
                                </select>
                            </td>
                            <td class="px-4 py-3"><input type="number" x-model.number="line.price" @input="recalc(line)" min="0" step="any" class="w-28 px-2 py-1 border border-border rounded-lg text-sm"></td>
                            <td class="px-4 py-3 text-sm text-text-primary font-medium whitespace-nowrap" x-text="fmt(line.total)"></td>
                            <td class="px-4 py-3"><button type="button" @click="removeLine(i)" class="text-danger hover:underline text-sm">Remove</button></td>
                        </tr>
                    </template>
                    <template x-if="!lines.length">
                        <tr><td colspan="7" class="px-4 py-6 text-center text-sm text-text-muted">No items yet — search and add products above.</td></tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Payment</h3>
        <p class="text-sm text-text-secondary mb-4">A sale may have multiple payments. The total can never exceed the sale total.</p>
        <template x-for="(p, i) in payments" :key="i">
            <div class="flex items-center justify-between text-sm bg-surface-2/70 rounded-lg px-4 py-2.5 mb-2 max-w-xl">
                <span class="text-text-secondary" x-text="p.method"></span>
                <span class="flex items-center gap-3"><span class="font-medium text-text-primary" x-text="fmt(p.amount)"></span><button type="button" @click="payments.splice(i, 1)" class="text-danger hover:underline text-xs">Remove</button></span>
            </div>
        </template>
        <p x-show="!payments.length" class="text-sm text-text-muted mb-3">No payment recorded yet — leave empty for a fully unpaid credit sale.</p>
        <div class="flex flex-col sm:flex-row gap-2 max-w-xl">
            <select x-model="payMethod" class="sm:w-40 px-3 py-2 bg-white border border-border rounded-lg text-sm">
                <option>Cash</option><option>Bank</option><option>Other</option>
            </select>
            <input type="number" x-model.number="payAmount" min="0" step="any" placeholder="NPR 0.00" class="flex-1 px-3 py-2 border border-border rounded-lg text-sm">
            <button type="button" @click="addPayment()" class="btn-secondary text-sm whitespace-nowrap">+ Add Payment</button>
        </div>
        <div x-show="outstanding > 0" x-cloak class="mt-4 max-w-xl">
            <label class="block text-sm font-medium text-text-primary mb-1">Due Date <span class="text-danger">*</span></label>
            <input type="date" x-model="dueDate" class="w-full sm:w-64 px-3 py-2 bg-white border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Sale Summary</h3>
        <div class="flex flex-col xl:flex-row gap-4">
            <div class="flex-1 grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Subtotal</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(subtotal)"></p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Total</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(subtotal)"></p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Paid</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(paid)"></p>
                </div>
                <div class="rounded-lg px-4 py-3" :class="outstanding > 0 ? 'bg-danger-bg/60' : 'bg-success-bg/60'">
                    <p class="text-xs text-text-muted">Outstanding</p>
                    <p class="text-base font-semibold tabular-nums mt-0.5" :class="outstanding > 0 ? 'text-danger' : 'text-success'" x-text="fmt(outstanding)"></p>
                </div>
            </div>
            <div class="flex flex-col justify-center xl:w-64 shrink-0">
                <button type="button" @click="completeSale()" class="btn-primary w-full text-base py-3">Complete Sale · <span x-text="fmt(subtotal)"></span></button>
            </div>
        </div>
    </div>
</div>

<script>
function newSaleForm() {
    const products = [
        { code: 'NOD-001', name: 'Wai Wai Noodles', unit: 'BOX', secUnit: 'PCS', conv: 24, price: 2400, stock: 45 },
        { code: 'RIC-001', name: 'Basmati Rice 25kg', unit: 'BAG', secUnit: 'KG', conv: 25, price: 3200, stock: 8 },
        { code: 'OIL-001', name: 'Sunflower Oil 1L', unit: 'BOTTLE', secUnit: null, conv: null, price: 220, stock: 0 },
        { code: 'BIS-001', name: 'Britannia Biscuits', unit: 'PACK', secUnit: 'PCS', conv: 12, price: 120, stock: 60 },
        { code: 'SUG-001', name: 'Sugar 1kg', unit: 'KG', secUnit: null, conv: null, price: 140, stock: 25 },
        { code: 'MIL-001', name: 'Milk 500ml', unit: 'PACK', secUnit: null, conv: null, price: 65, stock: 40 },
    ];
    return {
        products,
        customer: 'Walk-in Customer',
        search: '', searchOpen: false,
        lines: [], payments: [],
        payMethod: 'Cash', payAmount: null, dueDate: '', errors: [],
        get filteredProducts() {
            const q = this.search.trim().toLowerCase();
            if (q.length < 1) return [];
            return this.products.filter(p => p.name.toLowerCase().includes(q) || p.code.toLowerCase().includes(q)).slice(0, 6);
        },
        unitPrice(p, unit) {
            if (unit === p.unit || !p.secUnit) return p.price;
            return Math.round((p.price / p.conv) * 100) / 100;
        },
        baseQty(line) {
            const p = line.product;
            return line.unit === p.unit || !p.secUnit ? (line.qty || 0) : (line.qty || 0) / p.conv;
        },
        addItem(p) {
            if (this.lines.some(l => l.code === p.code)) { this.searchOpen = false; this.search = ''; return; }
            const line = { product: p, code: p.code, name: p.name, qty: 1, unit: p.unit, price: p.price, total: 0, ok: true, stockNote: '' };
            this.lines.push(line); this.recalc(line);
            this.search = ''; this.searchOpen = false;
        },
        removeLine(i) { this.lines.splice(i, 1); },
        unitChanged(line) { line.price = this.unitPrice(line.product, line.unit); this.recalc(line); },
        recalc(line) {
            line.total = Math.round((line.qty || 0) * (line.price || 0) * 100) / 100;
            const need = this.baseQty(line);
            line.ok = need <= line.product.stock;
            line.stockNote = line.ok
                ? 'Stock impact: -' + (Math.round(need * 10000) / 10000) + ' ' + line.product.unit
                : 'Insufficient stock. Available: ' + line.product.stock + ' ' + line.product.unit;
        },
        get subtotal() { return Math.round(this.lines.reduce((s, l) => s + (l.total || 0), 0) * 100) / 100; },
        get paid() { return Math.round(this.payments.reduce((s, p) => s + (p.amount || 0), 0) * 100) / 100; },
        get outstanding() { return Math.round((this.subtotal - this.paid) * 100) / 100; },
        addPayment() {
            const amt = Number(this.payAmount || 0);
            if (!(amt > 0) || amt > this.outstanding) return;
            this.payments.push({ method: this.payMethod, amount: Math.round(amt * 100) / 100 });
            this.payAmount = null;
        },
        completeSale() {
            this.errors = [];
            if (!this.lines.length) this.errors.push('Add at least one product to the sale.');
            this.lines.forEach(l => {
                if (!(l.qty > 0)) this.errors.push(l.name + ': quantity must be greater than 0.');
                if (!l.ok) this.errors.push(l.name + ' does not have enough stock. Available: ' + l.product.stock + ' ' + l.product.unit + '.');
            });
            if (this.paid > this.subtotal) this.errors.push('Payment exceeds the sale total.');
            if (this.outstanding > 0 && this.customer === 'Walk-in Customer') this.errors.push('A customer is required for a credit or partially paid sale.');
            if (this.outstanding > 0 && !this.dueDate) this.errors.push('A due date is required when the sale has an outstanding balance.');
            if (!this.errors.length) window.location.href = '{{ route('sales.index') }}';
            else window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        fmt(n) { return 'NPR ' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
    };
}
</script>