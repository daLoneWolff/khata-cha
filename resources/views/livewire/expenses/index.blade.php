<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Expenses</h1>
        <a href="{{ route('expenses.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Expense
        </a>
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

    <div class="bg-surface border border-border rounded-lg overflow-hidden table-card">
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
                @forelse ($expenses as $expense)
                    <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('expenses.show', ['id' => $expense->id]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('expenses.show', ['id' => $expense->id]) }}'}">
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $expense->expense_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $expense->expense_category_name_snapshot }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR {{ number_format($expense->amount, 2) }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $expense->payment_method_name_snapshot }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $expense->note ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center h-[40vh] align-middle">
                            <div class="relative inline-flex flex-col items-center justify-center px-8 py-6">
                                <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 h-[36vh] w-auto text-border/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <p class="relative text-base font-semibold text-text-primary">No expenses yet</p>
                                <p class="relative text-sm text-text-secondary mt-1">Record your first expense to see it here.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($expenses->count())
        <p class="text-sm text-text-secondary">Total for the selected filters: <span class="font-semibold text-text-primary">NPR {{ number_format($total, 2) }}</span></p>
    @endif
</div>

