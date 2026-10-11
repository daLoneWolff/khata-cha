<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Expenses</h1>
        <a href="{{ route('expenses.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Expense
        </a>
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
                    <option>Water</option>
                    <option>Internet/Phone</option>
                    <option>Transportation</option>
                    <option>Salary/Wages</option>
                    <option>Packaging</option>
                    <option>Repairs &amp; Maintenance</option>
                    <option>Office Supplies</option>
                    <option>Cleaning</option>
                    <option>Other</option>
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

    <div class="bg-white border border-border rounded-lg overflow-hidden">
        <table class="w-full">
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
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-01</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Rent</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 15,000</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Bank</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">October shop rent</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-002']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-002']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-02</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Electricity</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 4,500</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Cash</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Monthly electricity bill</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-003']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-003']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-03</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Transportation</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 1,200</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Cash</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Stock pickup from Kalimati</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-004']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-004']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-04</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Salary/Wages</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 8,000</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Bank</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Staff salary</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => 'EXP-005']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => 'EXP-005']) }}'}">
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-05</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Internet/Phone</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 1,500</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Bank</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">WiFi + phone bill</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>