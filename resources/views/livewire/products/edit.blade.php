<div class="space-y-6" x-data="{ errors: [] }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Edit Product</h1>
            <p class="text-text-secondary mt-1">Wai Wai Noodles · NOD-001 — changes apply to future transactions only.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">Back to Products</a>
    </div>

    <div x-show="errors.length" x-cloak class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
        <p class="text-sm font-semibold text-danger mb-1">Unable to save product.</p>
        <ul class="list-disc list-inside text-sm text-danger">
            <template x-for="e in errors" :key="e"><li x-text="e"></li></template>
        </ul>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Basic Information</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Product Name <span class="text-danger">*</span></label>
                <input type="text" value="Wai Wai Noodles" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Item Code <span class="text-danger">*</span></label>
                <input type="text" value="NOD-001" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Category <span class="text-danger">*</span></label>
                <select class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option selected>Snacks</option>
                    <option>Grains</option>
                    <option>Cooking</option>
                    <option>Beverages</option>
                    <option>Dairy</option>
                    <option>Personal Care</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Product Image <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="file" accept="image/*" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm text-text-secondary file:mr-3 file:px-3 file:py-1 file:rounded-lg file:border-0 file:bg-primary-vlight file:text-primary file:text-sm file:font-medium">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-text-primary mb-1">Description <span class="text-text-muted font-normal">(optional)</span></label>
                <textarea rows="2" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">Nepal's favourite instant noodles, 24 pcs per box.</textarea>
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Units</h3>
        <div class="rounded-lg bg-warning-bg/50 border border-warning/20 px-4 py-3 text-sm text-text-primary">
            This unit conversion cannot be changed because this product already has transaction history. Historical quantities would become ambiguous.
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Primary Unit</label>
                <input type="text" value="BOX" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Secondary Unit</label>
                <input type="text" value="PCS" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Conversion Rate</label>
                <input type="text" value="1 BOX = 24 PCS" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Pricing</h3>
        <p class="text-sm text-text-secondary mb-4">Existing sales and purchases keep their original prices.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Default Selling Price <span class="text-danger">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                    <input type="number" value="2400" min="0" step="any" class="w-full pl-12 pr-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Default Purchase Price <span class="text-danger">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                    <input type="number" value="2000" min="0" step="any" class="w-full pl-12 pr-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Inventory</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Current Stock</label>
                <input type="text" value="45 BOX" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
                <p class="text-xs text-text-muted mt-1">Stock changes only through sales, purchases, returns, or Add Stock.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Low Stock Threshold</label>
                <input type="number" value="10" min="0" step="any" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
        <a href="{{ route('products.show', ['id' => 1]) }}" class="btn-secondary sm:w-auto w-full">Cancel</a>
        <a href="{{ route('products.show', ['id' => 1]) }}" class="btn-primary sm:w-auto w-full">Save Changes</a>
    </div>
</div>