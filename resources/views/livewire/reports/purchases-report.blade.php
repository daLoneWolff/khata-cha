<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Purchase Report</h1>
            <p class="text-text-secondary mt-1">Purchase totals, payments made, and outstanding for the selected period.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('purchases-report-table', 'purchases-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="bg-white border border-border rounded-xl p-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">From</label>
                <input type="date" value="2026-09-28" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">To</label>
                <input type="date" value="2026-10-06" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Supplier</label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
                    <option>All Suppliers</option>
                    <option>ABC Distributors</option>
                    <option>Sharma Wholesale</option>
                    <option>Everest Trading</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Status</label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
                    <option>All Statuses</option>
                    <option>Paid</option>
                    <option>Partially Paid</option>
                    <option>Unpaid</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Total Purchases</p>
            <p class="text-2xl font-bold text-text-primary mt-1">NPR 72,000.00</p>
        </div>
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Total Paid</p>
            <p class="text-2xl font-bold text-success mt-1">NPR 15,000.00</p>
        </div>
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Total Outstanding</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR 57,000.00</p>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl overflow-hidden">
        <table id="purchases-report-table" class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Purchase #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Paid</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.show', ['id' => 'PUR-001']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.show', ['id' => 'PUR-001']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">1 Oct 2026</td>
                    <td class="px-4 py-3 text-sm font-medium text-primary">PUR-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">ABC Distributors</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 30,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 10,000.00</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 20,000.00</td>
                    <td class="px-4 py-3"><span class="badge-warning">Partially Paid</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.show', ['id' => 'PUR-002']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.show', ['id' => 'PUR-002']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">3 Oct 2026</td>
                    <td class="px-4 py-3 text-sm font-medium text-primary">PUR-002</td>
                    <td class="px-4 py-3 text-sm text-text-primary">ABC Distributors</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 30,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 5,000.00</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 25,000.00</td>
                    <td class="px-4 py-3"><span class="badge-warning">Partially Paid</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.show', ['id' => 'PUR-003']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.show', ['id' => 'PUR-003']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">28 Sep 2026</td>
                    <td class="px-4 py-3 text-sm font-medium text-primary">PUR-003</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Sharma Wholesale</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 12,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 0.00</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 12,000.00</td>
                    <td class="px-4 py-3"><span class="badge-danger">Unpaid</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function downloadTableCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const rows = [];
    table.querySelectorAll('tr').forEach(function (tr) {
        const cells = [];
        tr.querySelectorAll('th, td').forEach(function (cell) {
            let text = cell.innerText.replace(/\s+/g, ' ').trim();
            if (text.indexOf(',') !== -1 || text.indexOf('"') !== -1) text = '"' + text.replace(/"/g, '""') + '"';
            cells.push(text);
        });
        rows.push(cells.join(','));
    });
    const blob = new Blob([rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename + '.csv';
    document.body.appendChild(link);
    link.click();
    setTimeout(function () { URL.revokeObjectURL(link.href); link.remove(); }, 100);
}
</script>