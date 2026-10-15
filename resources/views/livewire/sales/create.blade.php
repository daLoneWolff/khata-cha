<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">New Sale</h1>
            <p class="text-text-secondary mt-1">Walk-in cash sales need no customer. Credit or partially paid sales do.</p>
        </div>
        <a href="{{ route('sales.index') }}" class="btn-secondary">Back to Sales</a>
    </div>

    @if ($errors->any())
        <div class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
            <p class="text-sm font-semibold text-danger mb-1">Unable to complete sale.</p>
            <ul class="list-disc list-inside text-sm text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Customer</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Customer</label>
                <select wire:model="customer_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Walk-in Customer</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} · {{ $customer->phone }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-text-muted mt-1">A customer is required for a credit or partially paid sale.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Sale Date</label>
                <input type="date" wire:model="sale_date" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Sale Items</h3>
        <p class="text-sm text-text-secondary mb-4">Search by item name or code. Selling price is prefilled — you may change it for this sale.</p>
        <div class="relative mb-4 max-w-xl">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" wire:model.live="search" wire:focus="$set('searchOpen', true)" placeholder="Search product..." class="w-full pl-10 pr-4 py-2 bg-surface-2 border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
            @if ($searchOpen && $results->count())
                <div class="absolute top-full left-0 right-0 mt-1 bg-surface border border-border rounded-lg shadow-lg overflow-hidden z-20 max-h-64 overflow-y-auto">
                    @foreach ($results as $product)
                        <button type="button" wire:click="addProduct({{ $product->id }})" class="w-full flex items-center justify-between px-4 py-2.5 hover:bg-surface-2 text-left">
                            <span><span class="text-sm font-medium text-text-primary">{{ $product->name }}</span> <span class="text-xs text-text-muted">{{ $product->item_code }}</span></span>
                            <span class="text-xs text-text-secondary">Stock: {{ \App\Support\Quantity::trim($product->current_stock) }} {{ $product->primaryUnit->name }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-surface-2">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Qty</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Price</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                        <th class="px-4 py-2 w-16"><span class="sr-only">Remove</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($lines as $i => $line)
                        @php([$ok, $stockNote] = $this->stockNote($line))
                        <tr>
                            <td class="px-4 py-3 text-sm text-text-secondary whitespace-nowrap">{{ $line['code'] }}</td>
                            <td class="px-4 py-3">
                                <p class="text-sm font-medium text-text-primary">{{ $line['name'] }}</p>
                                <p class="text-xs {{ $ok ? 'text-text-muted' : 'text-danger' }}">{{ $stockNote }}</p>
                            </td>
                            <td class="px-4 py-3"><input type="number" wire:model.live="lines.{{ $i }}.qty" min="0.0001" step="any" class="w-24 px-2 py-1 border border-border rounded-lg text-sm"></td>
                            <td class="px-4 py-3">
                                <select wire:model.live="lines.{{ $i }}.unit_id" class="px-2 py-1 border border-border rounded-lg text-sm">
                                    <option value="{{ $line['primary_unit_id'] }}">{{ $line['primary_unit'] }}</option>
                                    @if ($line['secondary_unit_id'])
                                        <option value="{{ $line['secondary_unit_id'] }}">{{ $line['secondary_unit'] }}</option>
                                    @endif
                                </select>
                            </td>
                            <td class="px-4 py-3"><input type="number" wire:model.live="lines.{{ $i }}.unit_price" min="0" step="any" class="w-28 px-2 py-1 border border-border rounded-lg text-sm"></td>
                            <td class="px-4 py-3 text-sm text-text-primary font-medium whitespace-nowrap">NPR {{ number_format($this->lineTotal($line), 2) }}</td>
                            <td class="px-4 py-3"><button type="button" wire:click="removeLine({{ $i }})" class="text-danger hover:underline text-sm">Remove</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-sm text-text-muted">No items yet — search and add products above.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Payment</h3>
        <p class="text-sm text-text-secondary mb-4">A sale may have multiple payments. The total can never exceed the sale total.</p>
        @foreach ($payments as $i => $payment)
            <div class="flex items-center justify-between text-sm bg-surface-2/70 rounded-lg px-4 py-2.5 mb-2 max-w-xl">
                <span class="text-text-secondary">{{ $payment['method'] }}</span>
                <span class="flex items-center gap-3"><span class="font-medium text-text-primary">NPR {{ number_format($payment['amount'], 2) }}</span><button type="button" wire:click="removePayment({{ $i }})" class="text-danger hover:underline text-xs">Remove</button></span>
            </div>
        @endforeach
        @if (! count($payments))
            <p class="text-sm text-text-muted mb-3">No payment recorded yet — leave empty for a fully unpaid credit sale.</p>
        @endif
        <div class="flex flex-col sm:flex-row gap-2 max-w-xl">
            <select wire:model="pay_method_id" class="sm:w-40 px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                @foreach ($methods as $method)
                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                @endforeach
            </select>
            <input type="number" wire:model="pay_amount" min="0" step="any" placeholder="NPR 0.00" class="flex-1 min-w-0 px-3 py-2 border border-border rounded-lg text-sm">
            <button type="button" wire:click="addPayment" class="btn-secondary text-sm whitespace-nowrap">+ Add Payment</button>
        </div>
        <div class="mt-4 max-w-xl">
            <label class="block text-sm font-medium text-text-primary mb-1">Due Date @if ($this->outstanding() > 0)<span class="text-danger">*</span>@endif</label>
            <input type="date" wire:model="due_date" class="w-full sm:w-64 px-3 py-2 bg-surface border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Sale Summary</h3>
        <div class="flex flex-col xl:flex-row gap-4">
            <div class="flex-1 grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Subtotal</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($this->subtotal(), 2) }}</p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Total</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($this->subtotal(), 2) }}</p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Paid</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">NPR {{ number_format($this->paidTotal(), 2) }}</p>
                </div>
                <div class="rounded-lg px-4 py-3 {{ $this->outstanding() > 0 ? 'bg-danger-bg/60' : 'bg-success-bg/60' }}">
                    <p class="text-xs text-text-muted">Outstanding</p>
                    <p class="text-base font-semibold tabular-nums mt-0.5 {{ $this->outstanding() > 0 ? 'text-danger' : 'text-success' }}">NPR {{ number_format($this->outstanding(), 2) }}</p>
                </div>
            </div>
            <div class="flex flex-col justify-center xl:w-64 shrink-0">
                <button type="button" wire:click="complete" class="btn-primary w-full text-base py-3">Complete Sale · NPR {{ number_format($this->subtotal(), 2) }}</button>
            </div>
        </div>
    </div>
</div>

