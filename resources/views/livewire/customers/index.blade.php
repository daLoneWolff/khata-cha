<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Customers</h1>
        <a href="{{ route('customers.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Add Customer
        </a>
    </div>

    <div id="customer-table" class="bg-white border border-border rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Phone</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Outstanding</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('customers.show', ['id' => 1]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('customers.show', ['id' => 1]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-primary-light text-primary flex items-center justify-center text-xs font-semibold shrink-0">RT</div>
                            <span class="text-sm font-medium text-text-primary">Ramesh Thapa</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-secondary">9841000001</td>
                    <td class="px-4 py-3 text-sm text-danger font-medium">NPR 15,000</td>
                    <td class="px-4 py-3"><span class="badge-danger">Overdue</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 top-full mt-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('customers.edit', ['id' => 1]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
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
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('customers.show', ['id' => 2]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('customers.show', ['id' => 2]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-success-bg text-success flex items-center justify-center text-xs font-semibold shrink-0">SD</div>
                            <span class="text-sm font-medium text-text-primary">Sita Devi</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-secondary">9841000002</td>
                    <td class="px-4 py-3 text-sm text-warning font-medium">NPR 8,500</td>
                    <td class="px-4 py-3"><span class="badge-warning">Due</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 top-full mt-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('customers.edit', ['id' => 2]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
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
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('customers.show', ['id' => 3]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('customers.show', ['id' => 3]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-warning-bg text-warning flex items-center justify-center text-xs font-semibold shrink-0">HB</div>
                            <span class="text-sm font-medium text-text-primary">Hari Bahadur</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-secondary">9841000003</td>
                    <td class="px-4 py-3 text-sm text-success font-medium">NPR 0</td>
                    <td class="px-4 py-3"><span class="badge-success">No Due</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 bottom-full mb-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('customers.edit', ['id' => 3]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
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
                <tr class="hover:bg-surface-2 cursor-pointer" tabindex="0" onclick="window.location.href='{{ route('customers.show', ['id' => 4]) }}'" onkeydown="if(event.key==='Enter'){window.location.href='{{ route('customers.show', ['id' => 4]) }}'}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-info-bg text-info flex items-center justify-center text-xs font-semibold shrink-0">AG</div>
                            <span class="text-sm font-medium text-text-primary">Anita Gurung</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-text-secondary">9841000004</td>
                    <td class="px-4 py-3 text-sm text-warning font-medium">NPR 3,200</td>
                    <td class="px-4 py-3"><span class="badge-warning">Due</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            <details class="relative" onclick="event.stopPropagation()">
                                <summary class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="Row actions">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="4" r="1.6"/><circle cx="10" cy="10" r="1.6"/><circle cx="10" cy="16" r="1.6"/></svg>
                                </summary>
                                <div class="absolute right-0 bottom-full mb-1 w-40 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-20">
                                    <a href="{{ route('customers.edit', ['id' => 4]) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                        Edit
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
        var scope = document.getElementById('customer-table');
        if (!scope) return;
        scope.querySelectorAll('details').forEach(function (d) {
            d.addEventListener('toggle', function () {
                if (d.open) scope.querySelectorAll('details[open]').forEach(function (o) { if (o !== d) o.open = false; });
            });
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('#customer-table details')) scope.querySelectorAll('details[open]').forEach(function (o) { o.open = false; });
        });
    })();
    </script>
</div>