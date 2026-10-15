<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Settle Payment</h1>
            <p class="text-sm text-text-secondary mt-1">{{ $customer->name }}</p>
            <p class="text-sm mt-0.5">Outstanding <span class="font-semibold text-danger">NPR {{ number_format($this->totalDue(), 2) }}</span></p>
        </div>
        <a href="{{ route('customers.show', ['id' => $customer->id]) }}" class="btn-secondary">Back to Customer</a>
    </div>

    @if ($errors->any())
        <div class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
            <p class="text-sm font-semibold text-danger mb-1">Payment cannot be saved.</p>
            <ul class="list-disc list-inside text-sm text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Payment Details</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Customer</label>
                <input type="text" value="{{ $customer->name }}" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Payment Date</label>
                <input type="date" wire:model="payment_date" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Amount <span class="text-danger">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                    <input type="number" wire:model.live="amount" min="0" step="any" placeholder="0.00" class="w-full pl-12 pr-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <p class="text-xs text-text-muted mt-1">Max NPR {{ number_format($this->totalDue(), 2) }}. No advances.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Payment Method</label>
                <select wire:model="method_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    @foreach ($methods as $method)
                        <option value="{{ $method->id }}">{{ $method->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4">
            <label class="block text-sm font-medium text-text-primary mb-1">Notes <span class="text-text-muted font-normal">(optional)</span></label>
            <input type="text" wire:model="note" placeholder="e.g. Settling oldest dues first" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
            <h3 class="text-base font-semibold text-text-primary">Dues to Settle</h3>
            <button type="button" wire:click="resetFifo" class="text-sm text-primary hover:underline">Reset to oldest-first (FIFO)</button>
        </div>
        <p class="text-sm text-text-secondary mb-4">Tick the sales this payment settles. Oldest dues fill first — adjust freely. Fully paid sales are settled and not listed.</p>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="px-4 py-2 text-left w-10"><span class="sr-only">Select</span></th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Sale</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Settle Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($dues as $i => $due)
                        <tr class="{{ $due['checked'] ? '' : 'bg-surface-2/50' }}">
                            <td class="px-4 py-3"><input type="checkbox" wire:model.live="dues.{{ $i }}.checked" class="w-4 h-4 rounded border-border text-primary focus:ring-primary"></td>
                            <td class="px-4 py-3 text-sm font-medium text-text-primary">{{ $due['reference'] }}</td>
                            <td class="px-4 py-3 text-sm text-text-secondary">{{ $due['date'] }}</td>
                            <td class="px-4 py-3 text-sm text-danger font-medium whitespace-nowrap">NPR {{ number_format($due['outstanding'], 2) }}</td>
                            <td class="px-4 py-3">
                                <input type="number" wire:model.live="dues.{{ $i }}.allocated" @disabled(! $due['checked']) min="0" step="any" class="w-36 px-2 py-1 border border-border rounded-lg text-sm disabled:opacity-40">
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-text-muted">No outstanding dues — nothing to settle.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Payment Summary</h3>
        <div class="flex flex-col xl:flex-row gap-4">
            <div class="flex-1 grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Total Payment</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($amount !== '' ? $amount : 0, 2) }}</p>
                </div>
                <div class="rounded-lg px-4 py-3 {{ $this->allocatedTotal() == $this->totalDue() || $this->allocatedTotal() == ($amount !== '' ? $amount : 0) ? 'bg-success-bg/60' : 'bg-surface-2/70' }}">
                    <p class="text-xs text-text-muted">Allocated</p>
                    <p class="text-base font-semibold tabular-nums mt-0.5 text-text-primary">NPR {{ number_format($this->allocatedTotal(), 2) }}</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row xl:flex-col gap-2 xl:w-52 shrink-0 xl:justify-center">
                <button type="button" wire:click="save" class="btn-primary w-full">Save Payment</button>
                <a href="{{ route('customers.show', ['id' => $customer->id]) }}" class="btn-secondary w-full text-center">Cancel</a>
            </div>
        </div>
    </div>
</div>

