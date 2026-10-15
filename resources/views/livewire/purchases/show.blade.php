<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">Purchase #{{ $purchase->reference }}</h1>
            <span class="{{ $purchase->liveStatusBadge() }}">{{ $purchase->liveStatusLabel() }}</span>
        </div>
        <a href="{{ route('purchases.index') }}" class="btn-secondary">Back to Purchases</a>
    </div>

    <div class="bg-surface border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 pt-5 pb-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Date</span>
            <span class="text-sm font-medium text-text-primary">{{ $purchase->purchase_date->format('j M Y') }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Supplier</span>
            <span class="text-right"><span class="block text-sm font-medium text-text-primary">{{ $purchase->supplier->name }}</span><span class="block text-xs text-text-muted">{{ $purchase->supplier->phone }}</span></span>
        </div>
        @if ($purchase->due_date)
            <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-sm text-text-secondary">Due Date</span>
                <span class="text-sm font-medium {{ $purchase->outstanding_amount > 0 ? 'text-danger' : 'text-text-primary' }}">{{ $purchase->due_date->format('j M Y') }}</span>
            </div>
        @endif
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Status</span>
            <span class="{{ $purchase->liveStatusBadge() }}">{{ $purchase->liveStatusLabel() }}</span>
        </div>
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-3">Items ({{ $purchase->lines->count() }})</p>
            <div class="overflow-x-auto border border-border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-surface-2">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Qty</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($purchase->lines as $line)
                            <tr>
                                <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">{{ $line->product->item_code }}</td>
                                <td class="px-4 py-2.5 text-sm text-text-primary">{{ $line->product_name_snapshot }}</td>
                                <td class="px-4 py-2.5 text-sm text-text-secondary">{{ \App\Support\Quantity::trim($line->quantity) }}</td>
                                <td class="px-4 py-2.5 text-sm text-text-secondary">{{ $line->unit_name_snapshot }}</td>
                                <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">NPR {{ number_format($line->unit_price, 2) }}</td>
                                <td class="px-4 py-2.5 text-sm text-text-primary font-medium whitespace-nowrap">NPR {{ number_format($line->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Total</span>
            <span class="text-sm font-medium text-text-primary">NPR {{ number_format($purchase->total, 2) }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Paid</span>
            <span class="text-sm font-medium text-text-primary">NPR {{ number_format($purchase->paid_amount, 2) }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm font-semibold text-text-primary">Outstanding</span>
            <span class="text-sm font-semibold {{ $purchase->outstanding_amount > 0 ? 'text-danger' : 'text-text-primary' }}">NPR {{ number_format($purchase->outstanding_amount, 2) }}</span>
        </div>
        @if ($purchase->payments->count())
            <div class="px-5 py-4">
                <p class="text-sm text-text-secondary mb-2">Payments ({{ $purchase->payments->count() }})</p>
                <div class="space-y-2">
                    @foreach ($purchase->payments as $payment)
                        <div class="flex items-center justify-between text-sm bg-surface-2/70 rounded-lg px-4 py-2.5">
                            <span class="text-text-secondary">{{ $payment->payment_method_name_snapshot }} · {{ $payment->payment_date->format('j M Y') }}</span>
                            <span class="font-medium text-text-primary">NPR {{ number_format($payment->amount, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        @if ($purchase->supplierPaymentAllocations->count() || $purchase->purchaseReturns->count())
            <div class="px-5 py-4">
                <p class="text-sm text-text-secondary mb-2">Later payments and returns against this purchase</p>
                <div class="space-y-2">
                    @foreach ($purchase->supplierPaymentAllocations as $allocation)
                        <div class="flex items-center justify-between text-sm bg-primary-vlight/50 border border-primary/20 rounded-lg px-4 py-2.5">
                            <span class="text-text-secondary">{{ $allocation->payment->reference }} · {{ $allocation->payment->payment_date->format('j M Y') }} · {{ $allocation->payment->payment_method_name_snapshot }}</span>
                            <span class="font-medium text-text-primary">NPR {{ number_format($allocation->amount, 2) }}</span>
                        </div>
                    @endforeach
                    @foreach ($purchase->purchaseReturns as $purchaseReturn)
                        <a href="{{ route('purchases.returns.show', ['id' => $purchaseReturn->id]) }}" class="flex items-center justify-between text-sm bg-warning-bg/50 border border-warning/30 rounded-lg px-4 py-2.5 hover:bg-warning-bg">
                            <span class="text-text-secondary">{{ $purchaseReturn->reference }} · {{ $purchaseReturn->return_date->format('j M Y') }} · Return</span>
                            <span class="font-medium text-text-primary">NPR {{ number_format($purchaseReturn->total, 2) }}</span>
                        </a>
                        @if ($purchaseReturn->refund)
                            <div class="flex items-center justify-between text-sm bg-success-bg/50 border border-success/20 rounded-lg px-4 py-2.5">
                                <span class="text-text-secondary">{{ $purchaseReturn->refund->reference }} · {{ $purchaseReturn->refund->refund_date->format('j M Y') }} · Received back {{ $purchaseReturn->refund->payment_method_name_snapshot }}</span>
                                <span class="font-medium text-success">+NPR {{ number_format($purchaseReturn->refund->amount, 2) }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="px-1 py-3 flex items-center justify-between">
                    <span class="text-sm font-semibold text-text-primary">Current outstanding</span>
                    <span class="text-sm font-semibold {{ $purchase->currentOutstanding() > 0 ? 'text-danger' : 'text-success' }}">NPR {{ number_format($purchase->currentOutstanding(), 2) }}</span>
                </div>
                <p class="text-xs text-text-muted">Totals above show the purchase as completed. Payments made afterwards are listed here and reduce the current outstanding.</p>
            </div>
        @endif
        @if ($purchase->currentOutstanding() > 0)
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-3 bg-surface-2/40">
                <a href="{{ route('suppliers.payment', ['id' => $purchase->supplier->id]) }}" class="btn-primary sm:w-auto w-full text-center">Settle Payment</a>
            </div>
        @endif
    </div>
</div>

