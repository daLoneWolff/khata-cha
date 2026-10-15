<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Purchase Returns</h1>
            <p class="text-text-secondary mt-1">Goods sent back to suppliers — removed from stock and adjusted against the original purchase.</p>
        </div>
        <a href="{{ route('purchases.returns.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            New Purchase Return
        </a>
    </div>

    <div class="bg-surface border border-border rounded-lg overflow-hidden table-card">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Return #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Original Purchase</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Supplier</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Items Returned</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($returns as $return)
                    <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('purchases.returns.show', ['id' => $return->id]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('purchases.returns.show', ['id' => $return->id]) }}'}">
                        <td class="px-4 py-3 text-sm font-medium text-primary">{{ $return->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $return->return_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-primary">{{ $return->purchase->reference }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary">{{ $return->purchase->supplier->name }}</td>
                        <td class="px-4 py-3 text-sm text-text-secondary">{{ $return->lines->map(fn ($l) => $l->product_name_snapshot.' × '.\App\Support\Quantity::trim($l->quantity).' '.$l->unit_name_snapshot)->join(', ') }}</td>
                        <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR {{ number_format($return->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center h-[40vh] align-middle">
                            <p class="text-base font-semibold text-text-primary">No purchase returns yet</p>
                            <p class="text-sm text-text-secondary mt-1">Returned goods will appear here.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

