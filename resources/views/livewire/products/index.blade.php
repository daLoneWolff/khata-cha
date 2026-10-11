<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Products</h1>
        <a href="{{ route('products.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Product
        </a>
    </div>

    <div id="product-table" class="bg-white border border-border rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Product</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Item Code</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Selling Price</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Purchase Price</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Stock</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-surface-2 border border-border flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-text-primary">Wai Wai Noodles</div>
                                <div class="text-sm text-text-muted">BOX / 24 PCS</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-primary">Snacks</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">NOD-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 2,400</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 2,000</td>
                    <td class="px-4 py-3 text-sm text-text-primary">45 BOX</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 top-full mt-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('products.edit', ['id' => 1]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
                                    </a>
                                    <a href="{{ route('products.add-stock', ['id' => 1]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Add Stock
                                    </a>
                                    <a href="#" class="flex items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-bg/50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        Delete
                                    </a>
                                </div>
                            </details>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 2]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 2]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-surface-2 border border-border flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-text-primary">Basmati Rice 25kg</div>
                                <div class="text-sm text-text-muted">BAG / 25 KG</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-primary">Grains</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">RIC-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 3,200</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 2,800</td>
                    <td class="px-4 py-3 text-sm text-text-primary">8 BAG</td>
                    <td class="px-4 py-3"><span class="badge-warning">Low Stock</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 top-full mt-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('products.edit', ['id' => 2]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
                                    </a>
                                    <a href="{{ route('products.add-stock', ['id' => 2]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Add Stock
                                    </a>
                                    <a href="#" class="flex items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-bg/50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        Delete
                                    </a>
                                </div>
                            </details>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 3]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 3]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-surface-2 border border-border flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-text-primary">Sunflower Oil 1L</div>
                                <div class="text-sm text-text-muted">BOTTLE</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-primary">Cooking</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">OIL-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 220</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 195</td>
                    <td class="px-4 py-3 text-sm text-text-primary">0 BOTTLE</td>
                    <td class="px-4 py-3"><span class="badge-danger">Out of Stock</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 bottom-full mb-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('products.edit', ['id' => 3]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
                                    </a>
                                    <a href="{{ route('products.add-stock', ['id' => 3]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Add Stock
                                    </a>
                                    <a href="#" class="flex items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-bg/50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        Delete
                                    </a>
                                </div>
                            </details>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 4]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 4]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-surface-2 border border-border flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-text-primary">Britannia Biscuits</div>
                                <div class="text-sm text-text-muted">PACK / 12 PCS</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-primary">Snacks</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">BIS-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 120</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 100</td>
                    <td class="px-4 py-3 text-sm text-text-primary">60 PACK</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 bottom-full mb-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('products.edit', ['id' => 4]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
                                    </a>
                                    <a href="{{ route('products.add-stock', ['id' => 4]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Add Stock
                                    </a>
                                    <a href="#" class="flex items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-bg/50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        Delete
                                    </a>
                                </div>
                            </details>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('products.show', ['id' => 5]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('products.show', ['id' => 5]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-surface-2 border border-border flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-text-primary">Sugar 1kg</div>
                                <div class="text-sm text-text-muted">KG</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-primary">Grains</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">SUG-001</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 140</td>
                    <td class="px-4 py-3 text-sm text-text-primary">NPR 125</td>
                    <td class="px-4 py-3 text-sm text-text-primary">25 KG</td>
                    <td class="px-4 py-3"><span class="badge-success">In Stock</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 bottom-full mb-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('products.edit', ['id' => 5]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
                                    </a>
                                    <a href="{{ route('products.add-stock', ['id' => 5]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Add Stock
                                    </a>
                                    <a href="#" class="flex items-center gap-2 px-3 py-2 text-sm text-danger hover:bg-danger-bg/50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        Delete
                                    </a>
                                </div>
                            </details>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <script>
    (function () {
        var scope = document.getElementById('product-table');
        if (!scope) return;
        scope.querySelectorAll('details').forEach(function (d) {
            d.addEventListener('toggle', function () {
                if (d.open) scope.querySelectorAll('details[open]').forEach(function (o) { if (o !== d) o.open = false; });
            });
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('#product-table details')) scope.querySelectorAll('details[open]').forEach(function (o) { o.open = false; });
        });
    })();
    </script>
</div>