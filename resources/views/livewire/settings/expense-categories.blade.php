<div class="space-y-6" x-data="{ editOpen: false, editName: '' }">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Expense Categories</h1>
        <p class="text-text-secondary mt-1">Classify operating expenses for reporting.</p>
    </div>

    <div class="bg-white border border-border rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-border">
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" placeholder="New expense category..." class="flex-1 px-3 py-2 bg-white border border-border rounded-lg text-sm text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                <button type="button" class="btn-primary text-sm whitespace-nowrap">+ Add Category</button>
            </div>
        </div>
        <table class="w-full">
            <thead class="bg-surface-2">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Category</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Expenses</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-text-muted uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Rent</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">1</td>
                    <td class="px-4 py-3"><span class="badge-info">In use</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-1">
                            <button type="button" @click="editName = 'Rent'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Rent" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Electricity</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">1</td>
                    <td class="px-4 py-3"><span class="badge-info">In use</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-1">
                            <button type="button" @click="editName = 'Electricity'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Electricity" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Water</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">0</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end items-center gap-1">
                            <button type="button" @click="editName = 'Water'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Water" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            <span class="w-px h-5 bg-border"></span>
                            <button type="button" class="p-1.5 rounded-lg hover:bg-danger-bg text-danger" aria-label="Delete Water" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Internet/Phone</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">1</td>
                    <td class="px-4 py-3"><span class="badge-info">In use</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-1">
                            <button type="button" @click="editName = 'Internet/Phone'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Internet/Phone" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Transportation</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">1</td>
                    <td class="px-4 py-3"><span class="badge-info">In use</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-1">
                            <button type="button" @click="editName = 'Transportation'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Transportation" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Salary/Wages</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">1</td>
                    <td class="px-4 py-3"><span class="badge-info">In use</span></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-1">
                            <button type="button" @click="editName = 'Salary/Wages'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Salary/Wages" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Packaging</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">0</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end items-center gap-1">
                            <button type="button" @click="editName = 'Packaging'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Packaging" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            <span class="w-px h-5 bg-border"></span>
                            <button type="button" class="p-1.5 rounded-lg hover:bg-danger-bg text-danger" aria-label="Delete Packaging" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Repairs &amp; Maintenance</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">0</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end items-center gap-1">
                            <button type="button" @click="editName = 'Repairs & Maintenance'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Repairs and Maintenance" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            <span class="w-px h-5 bg-border"></span>
                            <button type="button" class="p-1.5 rounded-lg hover:bg-danger-bg text-danger" aria-label="Delete Repairs and Maintenance" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Office Supplies</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">0</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end items-center gap-1">
                            <button type="button" @click="editName = 'Office Supplies'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Office Supplies" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            <span class="w-px h-5 bg-border"></span>
                            <button type="button" class="p-1.5 rounded-lg hover:bg-danger-bg text-danger" aria-label="Delete Office Supplies" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Cleaning</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">0</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end items-center gap-1">
                            <button type="button" @click="editName = 'Cleaning'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Cleaning" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            <span class="w-px h-5 bg-border"></span>
                            <button type="button" class="p-1.5 rounded-lg hover:bg-danger-bg text-danger" aria-label="Delete Cleaning" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-surface-2">
                    <td class="px-4 py-3 text-sm font-medium text-text-primary">Other</td>
                    <td class="px-4 py-3 text-sm text-text-secondary">0</td>
                    <td class="px-4 py-3 text-sm text-text-muted">—</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end items-center gap-1">
                            <button type="button" @click="editName = 'Other'; editOpen = true" class="p-1.5 rounded-lg hover:bg-surface-2 text-text-secondary" aria-label="Edit Other" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            </button>
                            <span class="w-px h-5 bg-border"></span>
                            <button type="button" class="p-1.5 rounded-lg hover:bg-danger-bg text-danger" aria-label="Delete Other" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div x-show="editOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50" @click="editOpen = false"></div>
        <div class="relative bg-white border border-border rounded-xl p-5 w-full max-w-sm space-y-3">
            <h3 class="text-base font-semibold text-text-primary">Edit Expense Category</h3>
            <input type="text" x-model="editName" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            <div class="flex gap-2">
                <button type="button" @click="editOpen = false" class="btn-secondary flex-1 text-sm">Cancel</button>
                <button type="button" @click="editOpen = false" class="btn-primary flex-1 text-sm">Save</button>
            </div>
        </div>
    </div>
</div>