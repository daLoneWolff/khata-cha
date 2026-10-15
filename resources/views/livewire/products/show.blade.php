<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-2xl font-bold text-text-primary">{{ $product->name }}</h1>
            @if ($product->stockStatus() === 'in_stock')
                <span class="badge-success">In Stock</span>
            @elseif ($product->stockStatus() === 'low_stock')
                <span class="badge-warning">Low Stock</span>
            @else
                <span class="badge-danger">Out of Stock</span>
            @endif
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">Back to Products</a>
    </div>

    <div class="bg-surface border border-border rounded-xl divide-y divide-border overflow-hidden">
        <div class="px-5 py-4 flex flex-wrap items-center gap-4">
            <div class="w-16 h-16 rounded-xl bg-surface-2 border border-border flex items-center justify-center shrink-0 overflow-hidden">
                @if ($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-xs text-text-muted">No Image</span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-text-primary">{{ $product->name }}</p>
                <p class="text-xs text-text-muted">{{ $product->item_code }} · {{ $product->category->name }}</p>
                @if ($product->description)
                    <p class="text-xs text-text-muted mt-0.5">{{ $product->description }}</p>
                @endif
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('products.edit', ['id' => $product->id]) }}" class="btn-secondary text-sm">Edit</a>
                <a href="{{ route('products.add-stock', ['id' => $product->id]) }}" class="btn-primary text-sm">Add Stock</a>
            </div>
        </div>
        <div class="px-5 py-3.5 grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-text-muted">Current Stock</p>
                <p class="text-lg font-bold text-text-primary tabular-nums mt-0.5">{{ \App\Support\Quantity::trim($product->current_stock) }} {{ $product->primaryUnit->name }}</p>
                @if ($product->secondaryUnit)
                    <p class="text-xs text-text-muted">{{ \App\Support\Quantity::trim(\App\Support\Quantity::toSecondary((string) $product->current_stock, (string) $product->conversion_rate)) }} {{ $product->secondaryUnit->name }}</p>
                @endif
            </div>
            <div>
                <p class="text-xs text-text-muted">Low Stock Threshold</p>
                <p class="text-lg font-bold text-text-primary tabular-nums mt-0.5">{{ \App\Support\Quantity::trim($product->low_stock_threshold) }} {{ $product->primaryUnit->name }}</p>
                <p class="text-xs text-text-muted">Low Stock at or below this</p>
            </div>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Primary Unit</span>
            <span class="text-sm font-medium text-text-primary">{{ $product->primaryUnit->name }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Secondary Unit</span>
            <span class="text-sm font-medium text-text-primary">
                @if ($product->secondaryUnit)
                    {{ $product->secondaryUnit->name }} · 1 {{ $product->primaryUnit->name }} = {{ \App\Support\Quantity::trim($product->conversion_rate) }} {{ $product->secondaryUnit->name }}
                @else
                    —
                @endif
            </span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Default Selling Price</span>
            <span class="text-sm font-medium text-text-primary">NPR {{ number_format($product->default_selling_price, 2) }} / {{ $product->primaryUnit->name }}</span>
        </div>
        <div class="px-5 py-3.5 flex items-center justify-between">
            <span class="text-sm text-text-secondary">Default Purchase Price</span>
            <span class="text-sm font-medium text-text-primary">NPR {{ number_format($product->default_purchase_price, 2) }} / {{ $product->primaryUnit->name }}</span>
        </div>
        <div class="px-5 py-4">
            <p class="text-sm text-text-secondary mb-3">Recent Activity</p>
            <div class="overflow-x-auto border border-border rounded-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-surface-2">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Type</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Quantity</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($movements as $movement)
                            <tr>
                                <td class="px-4 py-2.5 text-sm text-text-secondary whitespace-nowrap">{{ $movement->movement_date->format('j M Y') }}</td>
                                <td class="px-4 py-2.5 text-sm text-text-primary">{{ ucfirst(strtolower($movement->movement_type)) }}</td>
                                <td class="px-4 py-2.5 text-sm font-medium whitespace-nowrap {{ bccomp((string) $movement->base_quantity, '0', 4) < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ bccomp((string) $movement->base_quantity, '0', 4) < 0 ? '−' : '+' }}{{ \App\Support\Quantity::trim($movement->quantity) }} {{ $movement->unit_name_snapshot }}
                                </td>
                                <td class="px-4 py-2.5 text-sm text-text-secondary">{{ $movement->remark ?? $movement->reference_label ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-text-muted">No stock activity yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

