<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Add Product</h1>
            <p class="text-text-secondary mt-1">Opening stock is your existing stock — it does not create a purchase or supplier due.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">Back to Products</a>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Product Name <span class="text-danger">*</span></label>
                    <input type="text" wire:model="name" placeholder="e.g. Basmati Rice 25kg" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('name') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Item Code <span class="text-danger">*</span></label>
                    <input type="text" wire:model="item_code" placeholder="e.g. RIC-001" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    <p class="text-xs text-text-muted mt-1">Must be unique within your shop.</p>
                    @error('item_code') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Category <span class="text-danger">*</span></label>
                    <select wire:model="category_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Select category...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Product Image <span class="text-text-muted font-normal">(optional)</span></label>
                    <input type="file" wire:model="photo" accept="image/*" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-secondary file:mr-3 file:px-3 file:py-1 file:rounded-lg file:border-0 file:bg-primary-vlight file:text-primary file:text-sm file:font-medium">
                    @error('photo') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-text-primary mb-1">Description <span class="text-text-muted font-normal">(optional)</span></label>
                    <textarea rows="2" wire:model="description" placeholder="Short description..." class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    @error('description') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-1">Units</h3>
            <p class="text-sm text-text-secondary mb-4">Inventory is always stored in the primary unit. Secondary quantities convert into it.</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Primary Unit <span class="text-danger">*</span></label>
                    <select wire:model.live="primary_unit_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">Select unit...</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('primary_unit_id') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Secondary Unit <span class="text-text-muted font-normal">(optional)</span></label>
                    <select wire:model.live="secondary_unit_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">None</option>
                        @foreach ($units as $unit)
                            @if ((string) $unit->id !== (string) $primary_unit_id)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    @error('secondary_unit_id') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Conversion Rate @if ($secondary_unit_id)<span class="text-danger">*</span>@endif</label>
                    <input type="number" wire:model="conversion_rate" @disabled(! $secondary_unit_id) min="0.0001" step="any" placeholder="e.g. 50" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary disabled:opacity-40">
                    @error('conversion_rate') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-1">Pricing</h3>
            <p class="text-sm text-text-secondary mb-4">Both prices are per primary unit. Changing them later affects future transactions only.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Default Selling Price <span class="text-danger">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                        <input type="number" wire:model="default_selling_price" min="0" step="any" placeholder="0.00" class="w-full pl-12 pr-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    @error('default_selling_price') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Default Purchase Price <span class="text-danger">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                        <input type="number" wire:model="default_purchase_price" min="0" step="any" placeholder="0.00" class="w-full pl-12 pr-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    @error('default_purchase_price') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-4">Inventory</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Opening Stock</label>
                    <div class="flex gap-2">
                        <input type="number" wire:model="opening_stock" min="0" step="any" placeholder="0" class="flex-1 min-w-0 px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                        <select wire:model="opening_unit_id" class="w-32 px-3 py-2 bg-surface border border-border rounded-lg text-sm">
                            @foreach ($units as $unit)
                                @if ((string) $unit->id === (string) $primary_unit_id || (string) $unit->id === (string) $secondary_unit_id)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    @error('opening_stock') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                    @error('opening_unit_id') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Low Stock Threshold</label>
                    <input type="number" wire:model="low_stock_threshold" min="0" step="any" placeholder="0" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                    <p class="text-xs text-text-muted mt-1">At or below this stock (above zero) the product shows Low Stock.</p>
                    @error('low_stock_threshold') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
            <a href="{{ route('products.index') }}" class="btn-secondary sm:w-auto w-full">Cancel</a>
            <button type="submit" class="btn-primary sm:w-auto w-full">Save Product</button>
        </div>
    </form>
</div>

