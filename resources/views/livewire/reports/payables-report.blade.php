<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Payables Report</h1>
            <p class="text-text-secondary mt-1">What the shop currently owes suppliers, by status.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('payables-report-table', 'payables-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Total Outstanding</p>
            <p class="text-2xl font-bold text-text-primary mt-1">NPR 57,000.00</p>
        </div>
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Due</p>
            <p class="text-2xl font-bold text-warning mt-1">NPR 45,000.00</p>
        </div>
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Overdue</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR 12,000.00</p>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl overflow-hidden">
        <table id="payables-report-table" class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Overdue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('suppliers.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('suppliers.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">ABC Distributors</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 45,000.00</td>
                    <td class="px-4 py-3 text-sm text-warning">NPR 45,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('suppliers.show', ['id' => 2]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('suppliers.show', ['id' => 2]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Sharma Wholesale</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 12,000.00</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 12,000.00</td>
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