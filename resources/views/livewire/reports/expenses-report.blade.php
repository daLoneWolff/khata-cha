<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Expense Report</h1>
            <p class="text-text-secondary mt-1">Paid operating expenses for the selected period.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('expenses-report-table', 'expenses-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="bg-white border border-border rounded-xl p-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">From</label>
                <input type="date" value="2026-10-01" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">To</label>
                <input type="date" value="2026-10-06" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Category</label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
                    <option>All Categories</option>
                    <option>Rent</option>
                    <option>Electricity</option>
                    <option>Transportation</option>
                    <option>Salary/Wages</option>
                    <option>Internet/Phone</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Payment Method</label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
                    <option>All Methods</option>
                    <option>Cash</option>
                    <option>Bank</option>
                    <option>Other</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Total Expenses</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR 30,200.00</p>
        </div>
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary mb-2">By Category</p>
            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between"><span class="text-text-secondary">Rent</span><span class="font-medium tabular-nums">NPR 15,000.00</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Salary/Wages</span><span class="font-medium tabular-nums">NPR 8,000.00</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Electricity</span><span class="font-medium tabular-nums">NPR 4,500.00</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Internet/Phone</span><span class="font-medium tabular-nums">NPR 1,500.00</span></div>
                <div class="flex justify-between"><span class="text-text-secondary">Transportation</span><span class="font-medium tabular-nums">NPR 1,200.00</span></div>
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl overflow-hidden">
        <table id="expenses-report-table" class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Amount</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Payment Method</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Note</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-001']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-001']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">1 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Rent</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 15,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Bank</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">October shop rent</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-002']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-002']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">2 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Electricity</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 4,500.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Cash</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Monthly electricity bill</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-003']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-003']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">3 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Transportation</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 1,200.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Cash</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Stock pickup from Kalimati</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-004']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-004']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">4 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Salary/Wages</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 8,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Bank</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Staff salary</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-005']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-005']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">5 Oct 2026</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Internet/Phone</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 1,500.00</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Bank</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">WiFi + phone bill</td>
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