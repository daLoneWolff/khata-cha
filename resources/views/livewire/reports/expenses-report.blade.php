<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Expense Report</h1>
            <p class="text-text-secondary mt-1">Paid operating expenses for the selected period.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('expenses-report-table', 'expenses-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="bg-surface border border-border rounded-xl p-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">From</label>
                <input type="date" wire:model.live="from" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">To</label>
                <input type="date" wire:model.live="to" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Category</label>
                <select wire:model.live="category_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Payment Method</label>
                <select wire:model.live="method_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    <option value="">All Methods</option>
                    @foreach ($methods as $method)
                        <option value="{{ $method->id }}">{{ $method->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Total Expenses</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR {{ number_format($total, 2) }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary mb-2">By Category</p>
            <div class="space-y-1.5 text-sm">
                @forelse ($byCategory as $name => $amount)
                    <p class="flex justify-between"><span class="text-text-secondary">{{ $name }}</span><span class="font-medium text-text-primary tabular-nums">NPR {{ number_format($amount, 2) }}</span></p>
                @empty
                    <p class="text-text-muted">No expenses in this period.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl overflow-hidden">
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
                @forelse ($expenses as $expense)
                    <tr class="hover:bg-surface-2 cursor-pointer" onclick="window.location.href='{{ route('expenses.show', ['id' => $expense->id]) }}'">
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $expense->expense_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $expense->expense_category_name_snapshot }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR {{ number_format($expense->amount, 2) }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $expense->payment_method_name_snapshot }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $expense->note ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-text-muted">No expenses in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

