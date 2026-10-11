<div class="space-y-6" x-data="{ tab: 'received' }">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Payment In</h1>
        <p class="text-text-secondary mt-1">Money received from customers against their credit sales.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <button type="button" @click="tab = 'received'" :class="tab === 'received' ? 'ring-1 ring-primary/30 border-primary/40 bg-primary-vlight/40' : ''" class="bg-white border border-border rounded-xl p-5 text-left transition-shadow hover:shadow-md">
            <p class="text-sm font-medium text-text-secondary">Received This Month</p>
            <p class="text-2xl font-bold text-success mt-1">NPR 5,000.00</p>
        </button>
        <button type="button" @click="tab = 'due'" :class="tab === 'due' ? 'ring-1 ring-primary/30 border-primary/40 bg-primary-vlight/40' : ''" class="bg-white border border-border rounded-xl p-5 text-left transition-shadow hover:shadow-md">
            <p class="text-sm font-medium text-text-secondary">Total Receivables Due</p>
            <p class="text-2xl font-bold text-warning mt-1">NPR 26,700.00</p>
        </button>
        <button type="button" @click="tab = 'overdue'" :class="tab === 'overdue' ? 'ring-1 ring-primary/30 border-primary/40 bg-primary-vlight/40' : ''" class="bg-white border border-border rounded-xl p-5 text-left transition-shadow hover:shadow-md">
            <p class="text-sm font-medium text-text-secondary">Overdue</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR 15,000.00</p>
        </button>
    </div>

    <div x-show="tab === 'received'" class="bg-white border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <h3 class="text-base font-semibold text-text-primary">Payments Received</h3>
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Payment #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Amount</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Method</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Allocated To</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-003']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-003']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">CPAY-001</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">5 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Ramesh Thapa</td>
                    <td class="px-4 py-3 text-sm text-success font-medium">NPR 2,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Cash</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">SALE-003</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-001']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-001']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">CPAY-002</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">3 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Ramesh Thapa</td>
                    <td class="px-4 py-3 text-sm text-success font-medium">NPR 3,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Bank</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">SALE-001</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-004']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-004']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">CPAY-003</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Anita Gurung</td>
                    <td class="px-4 py-3 text-sm text-success font-medium">NPR 1,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Cash</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">SALE-004</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div x-show="tab === 'due'" x-cloak class="bg-white border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <h3 class="text-base font-semibold text-text-primary">Receivables Due</h3>
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Sale</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-003</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">3 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Ramesh Thapa</td>
                    <td class="px-4 py-3 text-sm text-warning font-medium">NPR 10,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">8 Oct 2026</td>
                    <td class="px-4 py-3"><span class="badge-warning">Due</span></td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('customers.payment', ['id' => 1]) }}?sale=SALE-003" class="btn-primary text-xs px-3 py-1.5">Settle</a></td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-002</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Sita Devi</td>
                    <td class="px-4 py-3 text-sm text-warning font-medium">NPR 8,500.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">7 Oct 2026</td>
                    <td class="px-4 py-3"><span class="badge-warning">Due</span></td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('customers.payment', ['id' => 2]) }}?sale=SALE-002" class="btn-primary text-xs px-3 py-1.5">Settle</a></td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-004</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">4 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Anita Gurung</td>
                    <td class="px-4 py-3 text-sm text-warning font-medium">NPR 3,200.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">9 Oct 2026</td>
                    <td class="px-4 py-3"><span class="badge-warning">Due</span></td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('customers.payment', ['id' => 4]) }}?sale=SALE-004" class="btn-primary text-xs px-3 py-1.5">Settle</a></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div x-show="tab === 'overdue'" x-cloak class="bg-white border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <h3 class="text-base font-semibold text-text-primary">Overdue</h3>
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Sale</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-001</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">1 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Ramesh Thapa</td>
                    <td class="px-4 py-3 text-sm text-danger font-medium">NPR 5,000.00</td>
                    <td class="px-4 py-3 text-sm text-danger">5 Oct 2026</td>
                    <td class="px-4 py-3"><span class="badge-danger">Overdue</span></td>
                    <td class="px-4 py-3 text-right"><a href="{{ route('customers.payment', ['id' => 1]) }}?sale=SALE-001" class="btn-primary text-xs px-3 py-1.5">Settle</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>