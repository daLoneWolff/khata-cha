<div class="space-y-6" x-data="{ qty: 10, unit: 'BOX', conv: 24 }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Add Stock</h1>
            <p class="text-text-secondary mt-1">Wai Wai Noodles · NOD-001 — a stock increase only, not a purchase.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">Back to Products</a>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Stock Addition</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Quantity <span class="text-danger">*</span></label>
                <input type="number" x-model.number="qty" min="0.0001" step="any" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Unit</label>
                <select x-model="unit" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
                    <option>BOX</option>
                    <option>PCS</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Date</label>
                <input type="date" value="2026-10-06" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block text-sm font-medium text-text-primary mb-1">Remark <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="text" placeholder="e.g. Received from local market" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
        <p class="text-xs text-text-muted mt-4">No supplier, price, or payment is collected here. For supplier purchases use New Purchase.</p>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Stock Preview</h3>
        <div class="flex flex-col xl:flex-row gap-4">
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Current stock</p>
                    <p class="text-base font-semibold text-text-primary tabular-nums mt-0.5">45 BOX</p>
                </div>
                <div class="rounded-lg bg-surface-2/70 px-4 py-3">
                    <p class="text-xs text-text-muted">Added</p>
                    <p class="text-base font-semibold text-success tabular-nums mt-0.5">+<span x-text="unit === 'BOX' ? (qty || 0) : ((qty || 0) + ' PCS')"></span><span x-show="unit === 'PCS'" class="text-text-muted font-normal" x-text="' = ' + (Math.round(((qty || 0) / conv) * 10000) / 10000) + ' BOX'"></span></p>
                </div>
                <div class="rounded-lg bg-success-bg/60 px-4 py-3">
                    <p class="text-xs text-text-muted">New stock</p>
                    <p class="text-base font-semibold text-success tabular-nums mt-0.5" x-text="(Math.round((45 + (unit === 'BOX' ? (qty || 0) : (qty || 0) / conv)) * 10000) / 10000) + ' BOX'"></p>
                </div>
            </div>
            <div class="flex flex-col justify-center xl:w-52 shrink-0">
                <a href="{{ route('products.show', ['id' => 1]) }}" class="btn-primary w-full text-center">Add Stock</a>
            </div>
        </div>
    </div>
</div>