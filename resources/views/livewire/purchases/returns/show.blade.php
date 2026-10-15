<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">Purchase Return #{{ $return->reference }}</h1>
            <span class="badge-info">Completed</span>
        </div>
        <a href="{{ route('purchases.returns.index') }}" class="btn-secondary">Back to Returns</a>
    </div>

    <div class="bg-surface border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 pt-5 pb-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Date</span>
            <span class="text-sm font-medium text-text-primary">{{ $return->return_date->format('j M Y') }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Original Purchase</span>
            <a href="{{ route('purchases.show', ['id' => $return->purchase->id]) }}" class="text-sm font-medium text-primary hover:underline">{{ $return->purchase->reference }}</a>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Supplier</span>
            <span class="text-sm font-medium text-text-primary">{{ $return->purchase->supplier->name }}</span>
        </div>
        @if ($return->note)
            <div class="px-5 py-3.5 flex items-center justify-between">
                <span class="text-sm text-text-secondary">Note</span>
                <span class="text-sm font-medium text-text-primary text-right">{{ $return->note }}</span>
            </div>
        @endif
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-3">Returned Items ({{ $return->lines->count() }})</p>
            <div class="overflow-x-auto border border-border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-surface-2">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Qty</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($return->lines as $line)
                            <tr>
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
            <span class="text-sm font-semibold text-text-primary">Return Total</span>
            <span class="text-sm font-semibold text-text-primary">NPR {{ number_format($return->total, 2) }}</span>
        </div>
        <div class="px-5 py-4">
            <p class="text-xs text-text-muted">Goods left stock. The original purchase keeps its history; its current outstanding was reduced by this return.</p>
        </div>
    </div>
</div>

