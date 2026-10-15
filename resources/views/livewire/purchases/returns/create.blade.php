<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">New Purchase Return</h1>
            <p class="text-text-secondary mt-1">Returned goods leave stock and reduce the original purchase's outstanding.</p>
        </div>
        <a href="{{ route('purchases.returns.index') }}" class="btn-secondary">Back to Returns</a>
    </div>

    @if ($errors->any())
        <div class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
            <p class="text-sm font-semibold text-danger mb-1">Return cannot be saved.</p>
            <ul class="list-disc list-inside text-sm text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Original Purchase</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Purchase <span class="text-danger">*</span></label>
                <select wire:model.live="purchase_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Select purchase...</option>
                    @foreach ($purchases as $purchase)
                        <option value="{{ $purchase->id }}">{{ $purchase->reference }} · {{ $purchase->supplier->name }} · NPR {{ number_format($purchase->total, 2) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Return Date</label>
                <input type="date" wire:model="return_date" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-text-primary mb-1">Note <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="text" wire:model="note" placeholder="e.g. Expired batch" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Returned Items</h3>
        <p class="text-sm text-text-secondary mb-4">Tick the items going back to the supplier. Prices come from the original purchase and cannot be changed.</p>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="px-4 py-2 text-left w-10"><span class="sr-only">Select</span></th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Purchased</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Return Qty</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($items as $i => $item)
                        <tr class="{{ $item['checked'] ? '' : 'bg-surface-2/50' }}">
                            <td class="px-4 py-3"><input type="checkbox" wire:model.live="items.{{ $i }}.checked" class="w-4 h-4 rounded border-border text-primary focus:ring-primary"></td>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap">{{ $item['code'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary">{{ $item['name'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap">{{ $item['sold'] }}</td>
                            <td class="px-4 py-3">
                                <input type="number" wire:model.live="items.{{ $i }}.qty" @disabled(! $item['checked']) min="0.0001" step="any" class="w-24 px-2 py-1 border border-border rounded-lg text-sm disabled:opacity-40">
                            </td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $item['unit'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap">NPR {{ number_format($item['price'], 2) }}</td>
                            <td class="px-4 py-3 text-sm text-text-primary font-medium whitespace-nowrap">NPR {{ number_format($item['checked'] && is_numeric($item['qty']) ? $item['qty'] * $item['price'] : 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-sm text-text-muted">{{ $purchase_id !== '' ? 'Everything from this purchase was already returned.' : 'Select a purchase above to list its items.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($this->refundPreview() > 0)
        <div class="bg-warning-bg/60 border border-warning/30 rounded-xl px-4 py-3">
            <p class="text-sm text-text-primary">This return exceeds what is still owed. <span class="font-semibold">NPR {{ number_format($this->refundPreview(), 2) }}</span> will be received back from the supplier.</p>
            <div class="mt-2 max-w-xs">
                <label class="block text-sm font-medium text-text-primary mb-1">Refund Method</label>
                <select wire:model="refund_method_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    @foreach ($methods as $method)
                        <option value="{{ $method->id }}">{{ $method->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="bg-surface border border-border rounded-xl p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <p class="text-xs text-text-muted">Return Total</p>
                <p class="text-xl font-bold text-text-primary tabular-nums">NPR {{ number_format($this->total(), 2) }}</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
                <a href="{{ route('purchases.returns.index') }}" class="btn-secondary sm:w-auto w-full text-center">Cancel</a>
                <button type="button" wire:click="save" class="btn-primary sm:w-auto w-full">Save Return</button>
            </div>
        </div>
    </div>
</div>

