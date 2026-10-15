<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Receivables Report</h1>
            <p class="text-text-secondary mt-1">What customers currently owe, by status.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('receivables-report-table', 'receivables-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Total Outstanding</p>
            <p class="text-2xl font-bold text-text-primary mt-1">NPR {{ number_format($totalOutstanding, 2) }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Due</p>
            <p class="text-2xl font-bold text-warning mt-1">NPR {{ number_format($totalDue, 2) }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Overdue</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR {{ number_format($totalOverdue, 2) }}</p>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl overflow-hidden">
        <table id="receivables-report-table" class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Overdue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($rows as $row)
                    <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('customers.show', ['id' => $row['id']]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('customers.show', ['id' => $row['id']]) }}'}">
                        <td class="px-4 py-3 text-sm font-medium text-text-primary">{{ $row['name'] }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR {{ number_format($row['outstanding'], 2) }}</td>
                        <td class="px-4 py-3 text-sm text-warning">NPR {{ number_format($row['due'], 2) }}</td>
                        <td class="px-4 py-3 text-sm text-danger">NPR {{ number_format($row['overdue'], 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-text-muted">No outstanding receivables.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

