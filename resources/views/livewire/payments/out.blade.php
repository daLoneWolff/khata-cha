<div class="space-y-6" x-data="{ tab: 'paid' }">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Payment Out</h1>
        <p class="text-text-secondary mt-1">Money paid to suppliers against their purchase dues.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <button type="button" @click="tab = 'paid'" :class="tab === 'paid' ? 'ring-1 ring-primary/30 border-primary/40 bg-primary-vlight/40' : ''" class="bg-surface border border-border rounded-xl p-5 text-left transition-shadow hover:shadow-md">
            <p class="text-sm font-medium text-text-secondary">Paid This Month</p>
            <p class="text-2xl font-bold text-text-primary mt-1">NPR {{ number_format($paidThisMonth, 2) }}</p>
        </button>
        <button type="button" @click="tab = 'due'" :class="tab === 'due' ? 'ring-1 ring-primary/30 border-primary/40 bg-primary-vlight/40' : ''" class="bg-surface border border-border rounded-xl p-5 text-left transition-shadow hover:shadow-md">
            <p class="text-sm font-medium text-text-secondary">Total Payables Due</p>
            <p class="text-2xl font-bold text-warning mt-1">NPR {{ number_format($totalDue, 2) }}</p>
        </button>
        <button type="button" @click="tab = 'overdue'" :class="tab === 'overdue' ? 'ring-1 ring-primary/30 border-primary/40 bg-primary-vlight/40' : ''" class="bg-surface border border-border rounded-xl p-5 text-left transition-shadow hover:shadow-md">
            <p class="text-sm font-medium text-text-secondary">Overdue</p>
            <p class="text-2xl font-bold text-danger mt-1">NPR {{ number_format($totalOverdue, 2) }}</p>
        </button>
    </div>

    <div x-show="tab === 'paid'" class="bg-surface border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <h3 class="text-base font-semibold text-text-primary">Payments Made</h3>
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Payment #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Amount</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Method</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Allocated To</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($payments as $payment)
                    <tr class="hover:bg-surface-2">
                        <td class="px-4 py-3 text-sm font-medium text-primary">{{ $payment->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $payment->payment_date->format('j M Y') }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $payment->supplier->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR {{ number_format($payment->amount, 2) }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $payment->payment_method_name_snapshot }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $payment->allocations->map(fn ($a) => $a->purchase->reference)->join(', ') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-text-muted">No payments made yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="tab === 'due'" x-cloak class="bg-surface border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <h3 class="text-base font-semibold text-text-primary">Payables Due</h3>
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Purchase</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($duePurchases as $purchase)
                    <tr class="hover:bg-surface-2 cursor-pointer" onclick="window.location.href='{{ route('purchases.show', ['id' => $purchase->id]) }}'">
                        <td class="px-4 py-3 text-sm font-medium text-primary">{{ $purchase->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $purchase->supplier->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $purchase->due_date->format('j M Y') }}</td>
                        <td class="px-4 py-3 text-sm text-warning font-medium">NPR {{ number_format($purchase->currentOutstanding(), 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-text-muted">Nothing due.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="tab === 'overdue'" x-cloak class="bg-surface border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <h3 class="text-base font-semibold text-text-primary">Payables Overdue</h3>
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Purchase</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Due Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($overduePurchases as $purchase)
                    <tr class="hover:bg-surface-2 cursor-pointer" onclick="window.location.href='{{ route('purchases.show', ['id' => $purchase->id]) }}'">
                        <td class="px-4 py-3 text-sm font-medium text-primary">{{ $purchase->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $purchase->supplier->name }}</td>
                        <td class="px-4 py-3 text-sm text-danger">{{ $purchase->due_date->format('j M Y') }}</td>
                        <td class="px-4 py-3 text-sm text-danger font-medium">NPR {{ number_format($purchase->currentOutstanding(), 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-sm text-text-muted">Nothing overdue.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

