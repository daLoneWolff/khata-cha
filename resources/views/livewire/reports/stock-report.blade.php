<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Stock Report</h1>
            <p class="text-text-secondary mt-1">Current quantities on hand by product and status.</p>
        </div>
        <button type="button" onclick="downloadTableCSV('stock-report-table', 'stock-report')" class="btn-secondary text-sm whitespace-nowrap inline-flex items-center gap-2"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>Download CSV</button>
    </div>

    <div class="bg-white border border-border rounded-xl p-4">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Category</label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
                    <option>All Categories</option>
                    <option>Snacks</option>
                    <option>Grains</option>
                    <option>Cooking</option>
                    <option>Beverages</option>
                    <option>Dairy</option>
                    <option>Personal Care</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-text-muted mb-1">Stock Status</label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm">
                    <option>All Statuses</option>
                    <option>In Stock</option>
                    <option>Low Stock</option>
                    <option>Out of Stock</option>
                </select>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">In Stock</p>
            <p class="text-2xl font-bold text-success mt-1">8</p>
        </div>
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Low Stock</p>
            <p class="text-2xl font-bold text-warning mt-1">1</p>
        </div>
        <div class="bg-white border border-border rounded-xl p-5">
            <p class="text-sm font-medium text-text-secondary">Out of Stock</p>
            <p class="text-2xl font-bold text-danger mt-1">1</p>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl overflow-hidden">
        <table id="stock-report-table" class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Current Stock</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Unit</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Wai Wai Noodles</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Snacks</td>
                    <td class="px-4 py-3 text-sm text-text-primary">45</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">BOX</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 2]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 2]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Basmati Rice 25kg</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Grains</td>
                    <td class="px-4 py-3 text-sm text-text-primary">8</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">BAG</td>
                    <td class="px-4 py-3"><span class="badge-warning">Low Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 3]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 3]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Sunflower Oil 1L</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Cooking</td>
                    <td class="px-4 py-3 text-sm text-text-primary">0</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">BOTTLE</td>
                    <td class="px-4 py-3"><span class="badge-danger">Out of Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 4]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 4]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Britannia Biscuits</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Snacks</td>
                    <td class="px-4 py-3 text-sm text-text-primary">60</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">PACK</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 5]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 5]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Sugar 1kg</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Grains</td>
                    <td class="px-4 py-3 text-sm text-text-primary">25</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">KG</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Milk 500ml</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Dairy</td>
                    <td class="px-4 py-3 text-sm text-text-primary">40</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">PACK</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Red Label Tea 250g</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Beverages</td>
                    <td class="px-4 py-3 text-sm text-text-primary">30</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">PACK</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Dettol Soap 75g</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Personal Care</td>
                    <td class="px-4 py-3 text-sm text-text-primary">50</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">PCS</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Dove Shampoo 180ml</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Personal Care</td>
                    <td class="px-4 py-3 text-sm text-text-primary">18</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">BOTTLE</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Mineral Water 1L</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">Beverages</td>
                    <td class="px-4 py-3 text-sm text-text-primary">100</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">BOTTLE</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function downloadTableCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const rows = [];
    table.querySelectorAll('tr').forEach(function (tr) {
        const cells = [];
        tr.querySelectorAll('th, td').forEach(function (cell) {
            let text = cell.innerText.replace(/\s+/g, ' ').trim();
            if (text.indexOf(',') !== -1 || text.indexOf('"') !== -1) text = '"' + text.replace(/"/g, '""') + '"';
            cells.push(text);
        });
        rows.push(cells.join(','));
    });
    const blob = new Blob([rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename + '.csv';
    document.body.appendChild(link);
    link.click();
    setTimeout(function () { URL.revokeObjectURL(link.href); link.remove(); }, 100);
}
</script>