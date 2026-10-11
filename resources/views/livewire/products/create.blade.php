<div class="space-y-6" x-data="addProductForm()">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Add Product</h1>
            <p class="text-text-secondary mt-1">Opening stock is your existing stock — it does not create a purchase or supplier due.</p>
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
                <input type="text" x-model="name" placeholder="e.g. Basmati Rice 25kg" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Item Code <span class="text-danger">*</span></label>
                <input type="text" x-model="code" placeholder="e.g. RIC-001" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                <p class="text-xs text-text-muted mt-1">Must be unique within your shop.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Category <span class="text-danger">*</span></label>
                <select x-model="category" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Select category...</option>
                    <option>Snacks</option>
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
                <textarea rows="2" placeholder="Short description..." class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Units</h3>
        <p class="text-sm text-text-secondary mb-4">Inventory is always stored in the primary unit. Secondary quantities convert into it.</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Primary Unit <span class="text-danger">*</span></label>
                <select x-model="primaryUnit" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <template x-for="u in units" :key="u"><option x-text="u"></option></template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Secondary Unit <span class="text-text-muted font-normal">(optional)</span></label>
                <select x-model="secondaryUnit" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">None</option>
                    <template x-for="u in units" :key="u"><option x-show="u !== primaryUnit" x-text="u"></option></template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Conversion Rate <span class="text-danger" x-show="secondaryUnit">*</span></label>
                <input type="number" x-model.number="conversion" :disabled="!secondaryUnit" min="0.0001" step="any" placeholder="e.g. 50" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary disabled:opacity-40">
            </div>
        </div>
        <div x-show="secondaryUnit && conversion > 0" x-cloak class="mt-4 rounded-lg bg-primary-vlight/60 px-4 py-3 text-sm text-text-primary">
            <span class="font-semibold">1 <span x-text="primaryUnit"></span> = <span x-text="conversion"></span> <span x-text="secondaryUnit"></span></span>
            <span class="text-text-secondary"> — e.g. 10 <span x-text="secondaryUnit"></span> uses <span x-text="round4(10 / conversion)"></span> <span x-text="primaryUnit"></span> of stock.</span>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Pricing</h3>
        <p class="text-sm text-text-secondary mb-4">Both prices are per primary unit (<span x-text="primaryUnit"></span>). Changing them later affects future transactions only.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Default Selling Price <span class="text-danger">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                    <input type="number" x-model.number="sellPrice" min="0" step="any" placeholder="0.00" class="w-full pl-12 pr-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <p x-show="secondaryUnit && conversion > 0 && sellPrice > 0" class="text-xs text-text-muted mt-1">≈ <span x-text="fmt2(sellPrice / conversion)"></span> per <span x-text="secondaryUnit"></span></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Default Purchase Price <span class="text-danger">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                    <input type="number" x-model.number="buyPrice" min="0" step="any" placeholder="0.00" class="w-full pl-12 pr-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <p x-show="secondaryUnit && conversion > 0 && buyPrice > 0" class="text-xs text-text-muted mt-1">≈ <span x-text="fmt2(buyPrice / conversion)"></span> per <span x-text="secondaryUnit"></span></p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Inventory</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Opening Stock</label>
                <div class="flex gap-2">
                    <input type="number" x-model.number="opening" min="0" step="any" placeholder="0" class="flex-1 px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    <select x-model="openingUnit" class="w-32 px-3 py-2 bg-white border border-border rounded-lg text-sm">
                        <option x-text="primaryUnit"></option>
                        <option x-show="secondaryUnit" x-text="secondaryUnit"></option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Low Stock Threshold</label>
                <input type="number" x-model.number="threshold" min="0" step="any" placeholder="0" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                <p class="text-xs text-text-muted mt-1">At or below this stock (above zero) the product shows Low Stock.</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
        <a href="{{ route('products.index') }}" class="btn-secondary sm:w-auto w-full">Cancel</a>
        <button type="button" @click="saveProduct()" class="btn-primary sm:w-auto w-full">Save Product</button>
    </div>
</div>

<script>
function addProductForm() {
    return {
        name: '', code: '', category: '',
        units: ['Piece', 'Pack', 'Box', 'Bottle', 'Dozen', 'KG', 'Gram', 'Liter', 'ML', 'Bag'],
        primaryUnit: 'Box', secondaryUnit: '', conversion: null,
        sellPrice: null, buyPrice: null,
        opening: null, openingUnit: 'Box', threshold: null,
        errors: [],
        saveProduct() {
            this.errors = [];
            if (!this.name.trim()) this.errors.push('Product name is required.');
            if (!this.code.trim()) this.errors.push('Item code is required.');
            if (!this.category) this.errors.push('Category is required.');
            if (this.secondaryUnit) {
                if (this.secondaryUnit === this.primaryUnit) this.errors.push('Secondary unit must differ from the primary unit.');
                if (!(this.conversion > 0)) this.errors.push('Conversion rate must be greater than 0 when a secondary unit is set.');
            }
            if (!(this.sellPrice >= 0) || this.sellPrice === null) this.errors.push('Default selling price is required and cannot be negative.');
            if (!(this.buyPrice >= 0) || this.buyPrice === null) this.errors.push('Default purchase price is required and cannot be negative.');
            if (this.opening !== null && !(this.opening >= 0)) this.errors.push('Opening stock cannot be negative.');
            if (this.threshold !== null && !(this.threshold >= 0)) this.errors.push('Low stock threshold cannot be negative.');
            if (!this.errors.length) window.location.href = '{{ route('products.index') }}';
            else window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        round4(n) { return Math.round(Number(n || 0) * 10000) / 10000; },
        fmt2(n) { return 'NPR ' + Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
    };
}
</script>