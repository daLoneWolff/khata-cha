<div class="space-y-6" x-data="settlePaymentForm()">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Settle Payment</h1>
            <p class="text-sm text-text-secondary mt-1" x-text="customer.name"></p>
            <p class="text-sm mt-0.5">Outstanding <span class="font-semibold text-danger" x-text="fmt(customer.due)"></span></p>
        </div>
        <a :href="'/customers/' + customer.id" class="btn-secondary">Back to Customer</a>
    </div>

    <div x-show="errors.length" x-cloak class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
        <p class="text-sm font-semibold text-danger mb-1">Payment cannot be saved.</p>
        <ul class="list-disc list-inside text-sm text-danger">
            <template x-for="e in errors" :key="e"><li x-text="e"></li></template>
        </ul>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Payment Details</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Customer</label>
                <input type="text" :value="customer.name" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Payment Date</label>
                <input type="date" value="2026-10-06" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Amount <span class="text-danger">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                    <input type="number" x-model.number="amount" @input="applyFifo()" min="0" step="any" placeholder="0.00" class="w-full pl-12 pr-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <p class="text-xs text-text-muted mt-1">Max <span x-text="fmt(customer.due)"></span>. No advances.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Payment Method</label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option>Cash</option><option>Bank</option><option>Other</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-text-primary mb-1">Notes <span class="text-text-muted font-normal">(optional)</span></label>
            <input type="text" placeholder="e.g. Settling oldest dues first" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
            <h3 class="text-base font-semibold text-text-primary">Dues to Settle</h3>
            <button type="button" @click="resetFifo()" class="text-sm text-primary hover:underline">Reset to oldest-first (FIFO)</button>
        </div>
        <p class="text-sm text-text-secondary mb-4">Tick the sales this payment settles. Oldest dues fill first — adjust freely. Fully paid sales are settled and not listed.</p>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="px-4 py-2 text-left w-10"><span class="sr-only">Select</span></th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Sale</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Settle Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <template x-for="(s, i) in dues" :key="s.ref">
                        <tr :class="{ 'bg-surface-2/50': !s.checked }">
                            <td class="px-4 py-3"><input type="checkbox" x-model="s.checked" @change="applyFifo()" class="w-4 h-4 rounded border-border text-primary focus:ring-primary"></td>
                            <td class="px-4 py-3 text-sm font-medium text-text-primary" x-text="s.ref"></td>
                            <td class="px-4 py-3 text-sm text-text-secondary" x-text="s.date"></td>
                            <td class="px-4 py-3 text-sm text-danger font-medium whitespace-nowrap" x-text="fmt(s.outstanding)"></td>
                            <td class="px-4 py-3"><span class="text-xs font-medium px-2 py-0.5 rounded-full" :class="s.status === 'Overdue' ? 'bg-danger-bg text-danger' : 'bg-warning-bg text-warning'" x-text="s.status"></span></td>
                            <td class="px-4 py-3">
                                <input type="number" x-model.number="s.alloc" :disabled="!s.checked" min="0" :max="s.outstanding" step="any" class="w-36 px-2 py-1 border border-border rounded-lg text-sm disabled:opacity-40">
                                <p x-show="(s.alloc || 0) > s.outstanding" class="text-xs text-danger mt-1">Exceeds this sale's due.</p>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Payment Summary</h3>
        <div class="flex flex-col xl:flex-row gap-4">
            <div class="flex-1 grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Total Payment</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5" x-text="fmt(amount || 0)"></p>
                </div>
                <div class="rounded-lg px-4 py-3" :class="remainingDue === 0 ? 'bg-success-bg/60' : 'bg-surface-2/70'">
                    <p class="text-xs text-text-muted">Remaining</p>
                    <p class="text-base font-semibold tabular-nums mt-0.5" :class="remainingDue === 0 ? 'text-success' : 'text-text-primary'" x-text="fmt(remainingDue)"></p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row xl:flex-col gap-2 xl:w-52 shrink-0 xl:justify-center">
                <button type="button" @click="savePayment()" class="btn-primary w-full">Save Payment</button>
                <a :href="'/customers/' + customer.id" class="btn-secondary w-full text-center">Cancel</a>
            </div>
        </div>
    </div>
</div>

<script>
function settlePaymentForm() {
    const customers = {
        '1': { id: '1', name: 'Ramesh Thapa', due: 15000, dues: [
            { ref: 'SALE-001', date: '1 Oct 2026', outstanding: 5000, status: 'Overdue', checked: true, alloc: 0 },
            { ref: 'SALE-003', date: '3 Oct 2026', outstanding: 10000, status: 'Due', checked: true, alloc: 0 },
        ]},
        '2': { id: '2', name: 'Sita Devi', due: 8500, dues: [
            { ref: 'SALE-002', date: '2 Oct 2026', outstanding: 8500, status: 'Due', checked: true, alloc: 0 },
        ]},
        '4': { id: '4', name: 'Anita Gurung', due: 3200, dues: [
            { ref: 'SALE-004', date: '4 Oct 2026', outstanding: 3200, status: 'Due', checked: true, alloc: 0 },
        ]},
    };
    const pathId = (window.location.pathname.match(/customers\/(\d+)\/payment/) || [])[1] || '1';
    const customer = customers[pathId] || customers['1'];
    const params = new URLSearchParams(window.location.search);
    const focusSale = params.get('sale');
    const dues = JSON.parse(JSON.stringify(customer.dues));
    let amount = 2500;
    if (focusSale) {
        const target = dues.find(d => d.ref === focusSale);
        if (target) {
            dues.forEach(d => { d.checked = (d === target); d.alloc = 0; });
            amount = target.outstanding;
        }
    }
    return {
        customer: customer,
        amount: amount,
        dues: dues,
        errors: [],
        init() { this.applyFifo(); },
        resetFifo() {
            this.dues.forEach(d => { d.checked = true; d.alloc = 0; });
            this.applyFifo();
        },
        applyFifo() {
            let left = Number(this.amount || 0);
            this.dues.forEach(d => {
                if (!d.checked) { d.alloc = 0; return; }
                const give = Math.max(0, Math.min(left, d.outstanding));
                d.alloc = Math.round(give * 100) / 100;
                left = Math.round((left - give) * 100) / 100;
            });
        },
        get allocated() { return Math.round(this.dues.reduce((s, d) => s + (Number(d.alloc) || 0), 0) * 100) / 100; },
        get remaining() { return Math.round((Number(this.amount || 0) - this.allocated) * 100) / 100; },
        get remainingDue() { return Math.round((this.customer.due - Number(this.amount || 0)) * 100) / 100; },
        savePayment() {
            this.errors = [];
            const amt = Number(this.amount || 0);
            if (!(amt > 0)) this.errors.push('Payment amount must be greater than 0.');
            if (amt > this.customer.due) this.errors.push('Payment of ' + this.fmt(amt) + ' exceeds ' + this.customer.name + '\u2019s outstanding of ' + this.fmt(this.customer.due) + '. Advances are not supported.');
            let anyAlloc = false;
            this.dues.forEach(d => {
                const a = Number(d.alloc || 0);
                if (d.checked && a > 0) anyAlloc = true;
                if (a > d.outstanding) this.errors.push('Allocation to ' + d.ref + ' exceeds its outstanding of ' + this.fmt(d.outstanding) + '.');
                if (d.checked && !(a > 0)) this.errors.push(d.ref + ' is ticked but has no settle amount.');
            });
            if (!anyAlloc) this.errors.push('Tick at least one due sale to settle.');
            if (this.remaining !== 0) this.errors.push('Payment amount is ' + this.fmt(amt) + ', but allocations total ' + this.fmt(this.allocated) + '.');
            if (!this.errors.length) window.location.href = '/payments-in';
            else window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        fmt(n) { return 'NPR ' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
    };
}
</script>