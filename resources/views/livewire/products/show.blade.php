<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">Wai Wai Noodles</h1>
            <span class="badge-success">In Stock</span>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">Back to Products</a>
    </div>

    <div class="bg-white border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 py-4 flex flex-wrap items-center gap-4">
            <div class="w-16 h-16 rounded-xl bg-surface-2 border border-border flex items-center justify-center shrink-0">
                <span class="text-xs text-text-muted">No Image</span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-text-primary">Wai Wai Noodles</p>
                <p class="text-xs text-text-muted">NOD-001 · Snacks</p>
                <p class="text-xs text-text-muted mt-0.5">Nepal's favourite instant noodles, 24 pcs per box.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('products.edit', ['id' => 1]) }}" class="btn-secondary text-sm">Edit</a>
                <a href="{{ route('products.add-stock', ['id' => 1]) }}" class="btn-primary text-sm">Add Stock</a>
            </div>
        </div>
        <div class="px-5 py-3.5 grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-text-muted">Current Stock</p>
                <p class="text-lg font-bold text-text-primary tabular-nums mt-0.5">45 BOX</p>
                <p class="text-xs text-text-muted">1,080 PCS</p>
            </div>
            <div>
                <p class="text-xs text-text-muted">Low Stock Threshold</p>
                <p class="text-lg font-bold text-text-primary tabular-nums mt-0.5">10 BOX</p>
                <p class="text-xs text-text-muted">Low Stock at or below this</p>
            </div>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Primary Unit</span>
            <span class="text-sm font-medium text-text-primary">BOX</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Secondary Unit</span>
            <span class="text-sm font-medium text-text-primary">PCS · 1 BOX = 24 PCS</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Default Selling Price</span>
            <span class="text-sm font-medium text-text-primary">NPR 2,400.00 / BOX</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Default Purchase Price</span>
            <span class="text-sm font-medium text-text-primary">NPR 2,000.00 / BOX</span>
        </div>
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-3">Recent Activity</p>
            <div class="overflow-x-auto border border-border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-surface-2">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Type</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Change</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Reference</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">5 Oct 2026</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Sale</td>
                            <td class="px-4 py-2.5 text-sm text-danger font-medium whitespace-nowrap">−15 BOX</td>
                            <td class="px-4 py-2.5 text-sm text-primary">SALE-003</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">4 Oct 2026</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Stock Addition</td>
                            <td class="px-4 py-2.5 text-sm text-success font-medium whitespace-nowrap">+10 BOX</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">Received from local market</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">3 Oct 2026</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Purchase</td>
                            <td class="px-4 py-2.5 text-sm text-success font-medium whitespace-nowrap">+20 BOX</td>
                            <td class="px-4 py-2.5 text-sm text-primary">PUR-001</td>
                        </tr>
                        <tr>
                            <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">1 Oct 2026</td>
                            <td class="px-4 py-2.5 text-sm text-text-primary">Opening Stock</td>
                            <td class="px-4 py-2.5 text-sm text-success font-medium whitespace-nowrap">+30 BOX</td>
                            <td class="px-4 py-2.5 text-sm text-text-secondary">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-text-muted mt-3">30 + 20 + 10 − 15 = 45 BOX on hand. Activity is informational — completed transactions cannot be reversed.</p>
        </div>
    </div>
</div>