<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Expense Details</h1>
        <a href="{{ route('expenses.index') }}" class="btn-secondary">Back to Expenses</a>
    </div>

    <div class="bg-surface border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 pt-5 pb-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Date</span>
            <span class="text-sm font-medium text-text-primary">{{ $expense->expense_date->format('j M Y') }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Category</span>
            <span class="text-sm font-medium text-text-primary">{{ $expense->expense_category_name_snapshot }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Amount</span>
            <span class="text-sm font-medium text-text-primary">NPR {{ number_format($expense->amount, 2) }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Payment Method</span>
            <span class="text-sm font-medium text-text-primary">{{ $expense->payment_method_name_snapshot }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Note</span>
            <span class="text-sm font-medium text-text-primary text-right">{{ $expense->note ?? '—' }}</span>
        </div>
    </div>
</div>

