<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Add Stock</h1>
            <p class="text-text-secondary mt-1">{{ $product->name }} · {{ $product->item_code }} — a stock increase only, not a purchase.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">Back to Products</a>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-4">Stock Addition</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Quantity <span class="text-danger">*</span></label>
                    <input type="number" wire:model.live="quantity" min="0.0001" step="any" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('quantity') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Unit</label>
                    <select wire:model.live="unit_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                        <option value="{{ $product->primary_unit_id }}">{{ $product->primaryUnit->name }}</option>
                        @if ($product->secondaryUnit)
                            <option value="{{ $product->secondary_unit_id }}">{{ $product->secondaryUnit->name }}</option>
                        @endif
                    </select>
                    @error('unit_id') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Date</label>
                    <input type="date" wire:model="addition_date" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('addition_date') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-sm font-medium text-text-primary mb-1">Remark <span class="text-text-muted font-normal">(optional)</span></label>
                    <input type="text" wire:model="remark" placeholder="e.g. Received from local market" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('remark') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <p class="text-xs text-text-muted mt-4">No supplier, price, or payment is collected here. For supplier purchases use New Purchase.</p>
        </div>

        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-4">Stock Preview</h3>
            <div class="flex flex-col xl:flex-row gap-4">
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                        <p class="text-xs text-text-muted">Current stock</p>
                        <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">{{ \App\Support\Quantity::trim($product->current_stock) }} {{ $product->primaryUnit->name }}</p>
                    </div>
                    <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                        <p class="text-xs text-text-muted">Added</p>
                        <p class="text-base font-semibold text-success tabular-nums mt-0.5">
                            +{{ \App\Support\Quantity::trim($quantity ?: '0') }} {{ $unit?->name ?? '' }}
                            @if ($unit && (int) $unit->id !== (int) $product->primary_unit_id)
                                <span class="text-text-muted font-normal">= {{ \App\Support\Quantity::trim($baseQty) }} {{ $product->primaryUnit->name }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="rounded-lg bg-success-bg/60 px-4 py-3">
                        <p class="text-xs text-text-muted">New stock</p>
                        <p class="text-base font-semibold text-success tabular-nums mt-0.5">{{ \App\Support\Quantity::trim($newStock) }} {{ $product->primaryUnit->name }}</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center xl:w-52 shrink-0">
                    <button type="submit" class="btn-primary w-full text-center">Add Stock</button>
                </div>
            </div>
        </div>
    </form>
</div>

