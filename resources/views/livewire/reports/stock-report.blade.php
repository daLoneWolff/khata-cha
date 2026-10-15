<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Stock Report</h1>
            <p class="text-text-secondary mt-1">Current quantities on hand by product and status.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('stock-report-table', 'stock-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="bg-surface border border-border rounded-xl p-4">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Category</label>
                <select wire:model.live="category_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Stock Status</label>
                <select wire:model.live="status" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                    <option value="">All Statuses</option>
                    <option value="in_stock">In Stock</option>
                    <option value="low_stock">Low Stock</option>
                    <option value="out_of_stock">Out of Stock</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">In Stock</p>
            <p class="text-2xl font-bold text-success mt-1">{{ $inStock }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Low Stock</p>
            <p class="text-2xl font-bold text-warning mt-1">{{ $lowStock }}</p>
        </div>
        <div class="bg-surface border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Out of Stock</p>
            <p class="text-2xl font-bold text-danger mt-1">{{ $outOfStock }}</p>
        </div>
    </div>

    <div class="bg-surface border border-border rounded-xl overflow-hidden">
        <table id="stock-report-table" class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Opening Stock</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Current Stock</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($rows as $row)
                    <tr class="hover:bg-surface-2 cursor-pointer" onclick="window.location.href='{{ route('products.show', ['id' => $row['product']->id]) }}'">
                        <td class="px-4 py-3 text-sm font-medium text-text-primary">{{ $row['product']->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $row['product']->category->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ \App\Support\Quantity::trim($row['opening']) }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ \App\Support\Quantity::trim($row['product']->current_stock) }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $row['product']->primaryUnit->name }}</td>
                        <td class="px-4 py-3">
                            @if ($row['status'] === 'in_stock')
                                <span class="badge-success">In Stock</span>
                            @elseif ($row['status'] === 'low_stock')
                                <span class="badge-warning">Low Stock</span>
                            @else
                                <span class="badge-danger">Out of Stock</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-text-muted">No products match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

