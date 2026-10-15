<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">Sale #{{ $sale->reference }}</h1>
            <span class="{{ $sale->liveStatusBadge() }}">{{ $sale->liveStatusLabel() }}</span>
        </div>
        <a href="{{ route('sales.index') }}" class="btn-secondary">Back to Sales</a>
    </div>

    <div class="bg-surface border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 pt-5 pb-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Date</span>
            <span class="text-sm font-medium text-text-primary">{{ $sale->sale_date->format('j M Y') }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Customer</span>
            @if ($sale->customer)
                <span class="text-right"><span class="block text-sm font-medium text-text-primary">{{ $sale->customer->name }}</span><span class="block text-xs text-text-muted">{{ $sale->customer->phone }}</span></span>
            @else
                <span class="text-sm font-medium text-text-primary">Walk-in</span>
            @endif
        </div>
        @if ($sale->due_date)
            <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-sm text-text-secondary">Due Date</span>
                <span class="text-sm font-medium {{ $sale->outstanding_amount > 0 ? 'text-danger' : 'text-text-primary' }}">{{ $sale->due_date->format('j M Y') }}</span>
            </div>
        @endif
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Status</span>
            <span class="{{ $sale->liveStatusBadge() }}">{{ $sale->liveStatusLabel() }}</span>
        </div>
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-3">Items ({{ $sale->lines->count() }})</p>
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
                        @foreach ($sale->lines as $line)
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
            <span class="text-sm font-medium text-text-primary">NPR {{ number_format($sale->total, 2) }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Paid</span>
            <span class="text-sm font-medium text-text-primary">NPR {{ number_format($sale->paid_amount, 2) }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm font-semibold text-text-primary">Outstanding</span>
            <span class="text-sm font-semibold {{ $sale->outstanding_amount > 0 ? 'text-danger' : 'text-text-primary' }}">NPR {{ number_format($sale->outstanding_amount, 2) }}</span>
        </div>
        @if ($sale->payments->count())
            <div class="px-5 py-4">
                <p class="text-sm text-text-secondary mb-2">Payments ({{ $sale->payments->count() }})</p>
                <div class="space-y-2">
                    @foreach ($sale->payments as $payment)
                        <div class="flex items-center justify-between text-sm bg-surface-2/70 rounded-lg px-4 py-2.5">
                            <span class="text-text-secondary">{{ $payment->payment_method_name_snapshot }} · {{ $payment->payment_date->format('j M Y') }}</span>
                            <span class="font-medium text-text-primary">NPR {{ number_format($payment->amount, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        @if ($sale->customerPaymentAllocations->count() || $sale->saleReturns->count())
            <div class="px-5 py-4">
                <p class="text-sm text-text-secondary mb-2">Later payments and returns against this sale</p>
                <div class="space-y-2">
                    @foreach ($sale->customerPaymentAllocations as $allocation)
                        <div class="flex items-center justify-between text-sm bg-primary-vlight/50 border border-primary/20 rounded-lg px-4 py-2.5">
                            <span class="text-text-secondary">{{ $allocation->payment->reference }} · {{ $allocation->payment->payment_date->format('j M Y') }} · {{ $allocation->payment->payment_method_name_snapshot }}</span>
                            <span class="font-medium text-text-primary">NPR {{ number_format($allocation->amount, 2) }}</span>
                        </div>
                    @endforeach
                    @foreach ($sale->saleReturns as $saleReturn)
                        <a href="{{ route('sales.returns.show', ['id' => $saleReturn->id]) }}" class="flex items-center justify-between text-sm bg-warning-bg/50 border border-warning/30 rounded-lg px-4 py-2.5 hover:bg-warning-bg">
                            <span class="text-text-secondary">{{ $saleReturn->reference }} · {{ $saleReturn->return_date->format('j M Y') }} · Return</span>
                            <span class="font-medium text-text-primary">NPR {{ number_format($saleReturn->total, 2) }}</span>
                        </a>
                        @if ($saleReturn->refund)
                            <div class="flex items-center justify-between text-sm bg-danger-bg/50 border border-danger/20 rounded-lg px-4 py-2.5">
                                <span class="text-text-secondary">{{ $saleReturn->refund->reference }} · {{ $saleReturn->refund->refund_date->format('j M Y') }} · Refunded {{ $saleReturn->refund->payment_method_name_snapshot }}</span>
                                <span class="font-medium text-danger">−NPR {{ number_format($saleReturn->refund->amount, 2) }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="px-1 py-3 flex items-center justify-between">
                    <span class="text-sm font-semibold text-text-primary">Current outstanding</span>
                    <span class="text-sm font-semibold {{ $sale->currentOutstanding() > 0 ? 'text-danger' : 'text-success' }}">NPR {{ number_format($sale->currentOutstanding(), 2) }}</span>
                </div>
                <p class="text-xs text-text-muted">Totals above show the sale as completed. Payments made afterwards are listed here and reduce the current outstanding.</p>
            </div>
        @endif
        @if ($sale->currentOutstanding() > 0 && $sale->customer)
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-3 bg-surface-2/40">
                <a href="{{ route('customers.payment', ['id' => $sale->customer->id]) }}" class="btn-primary sm:w-auto w-full text-center">Settle Payment</a>
            </div>
        @endif
    </div>
</div>

