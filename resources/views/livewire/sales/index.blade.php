<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Sales</h1>
        <a href="{{ route('sales.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            New Sale
        </a>
    </div>

    <div class="bg-white border border-border rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Sale #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Paid</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-001']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-001']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Ramesh Thapa</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-01</td>
                    <td class="px-4 py-3"><span class="badge-warning">Partially Paid</span></td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 8,000</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 3,000</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 5,000</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-002']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-002']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-002</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Sita Devi</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-02</td>
                    <td class="px-4 py-3"><span class="badge-danger">Unpaid</span></td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 8,500</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 0</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 8,500</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-003']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-003']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-003</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Ramesh Thapa</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-03</td>
                    <td class="px-4 py-3"><span class="badge-warning">Partially Paid</span></td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 12,000</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 2,000</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 10,000</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-004']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-004']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-004</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Anita Gurung</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-04</td>
                    <td class="px-4 py-3"><span class="badge-danger">Unpaid</span></td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 3,200</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 0</td>
                    <td class="px-4 py-3 text-sm text-danger">NPR 3,200</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.show', ['id' => 'SALE-005']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.show', ['id' => 'SALE-005']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SALE-005</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Walk-in Customer</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-05</td>
                    <td class="px-4 py-3"><span class="badge-success">Paid</span></td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 4,500</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 4,500</td>
                    <td class="px-4 py-3 text-sm text-success">NPR 0</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>