<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Sales Returns</h1>
            <p class="text-text-secondary mt-1">Goods returned by customers — restocked and adjusted against the original sale.</p>
        </div>
        <a href="{{ route('sales.returns.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            New Sales Return
        </a>
    </div>

    <div class="bg-white border border-border rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Return #</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Original Sale</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Items Returned</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.returns.show', ['id' => 'SR-001']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.returns.show', ['id' => 'SR-001']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SR-001</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-05</td>
                    <td class="px-4 py-3 text-sm text-primary">SALE-003</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Ramesh Thapa</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Sunflower Oil 1L × 2 BOTTLE</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 440.00</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.returns.show', ['id' => 'SR-002']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.returns.show', ['id' => 'SR-002']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SR-002</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-04</td>
                    <td class="px-4 py-3 text-sm text-primary">SALE-002</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Sita Devi</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Britannia Biscuits × 4 PACK</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 480.00</td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('sales.returns.show', ['id' => 'SR-003']) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('sales.returns.show', ['id' => 'SR-003']) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-primary">SR-003</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">2026-10-03</td>
                    <td class="px-4 py-3 text-sm text-primary">SALE-004</td>
                    <td class="px-4 py-3 text-sm text-text-primary">Anita Gurung</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Sugar 1kg × 2 KG</td>
                    <td class="px-4 py-3 text-sm text-text-primary font-medium">NPR 280.00</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>