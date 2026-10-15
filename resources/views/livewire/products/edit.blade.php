<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Edit Product</h1>
            <p class="text-text-secondary mt-1">{{ $product->name }} · {{ $product->item_code }} — changes apply to future transactions only.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">Back to Products</a>
    </div>

    <form wire:submit="save" class="space-y-6">
        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Product Name <span class="text-danger">*</span></label>
                    <input type="text" wire:model="name" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('name') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Item Code</label>
                    <input type="text" value="{{ $product->item_code }}" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
                    <p class="text-xs text-text-muted mt-1">Item code cannot be changed.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Category <span class="text-danger">*</span></label>
                    <select wire:model="category_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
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
                    <textarea rows="2" wire:model="description" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    @error('description') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-1">Units</h3>
            @if ($unitsLocked)
                <div class="rounded-lg bg-warning-bg/50 border border-warning/20 px-4 py-3 text-sm text-text-primary">
                    This unit conversion cannot be changed because this product already has transaction history. Historical quantities would become ambiguous.
                </div>
            @endif
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Primary Unit</label>
                    @if ($unitsLocked)
                        <input type="text" value="{{ $product->primaryUnit->name }}" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
                    @else
                        <select wire:model="primary_unit_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Secondary Unit</label>
                    @if ($unitsLocked)
                        <input type="text" value="{{ $product->secondaryUnit?->name ?? '—' }}" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
                    @else
                        <select wire:model="secondary_unit_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">None</option>
                            @foreach ($units as $unit)
                                @if ((string) $unit->id !== (string) $primary_unit_id)
                                    <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Conversion Rate</label>
                    @if ($unitsLocked)
                        <input type="text" value="@if ($product->secondaryUnit)1 {{ $product->primaryUnit->name }} = {{ \App\Support\Quantity::trim($product->conversion_rate) }} {{ $product->secondaryUnit->name }}@else — @endif" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
                    @else
                        <input type="number" wire:model="conversion_rate" min="0.0001" step="any" placeholder="e.g. 50" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                        @error('conversion_rate') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                    @endif
                </div>
            </div>
            @error('primary_unit_id') <p class="text-sm text-danger mt-2">{{ $message }}</p> @enderror
            @error('secondary_unit_id') <p class="text-sm text-danger mt-2">{{ $message }}</p> @enderror
        </div>

        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-1">Pricing</h3>
            <p class="text-sm text-text-secondary mb-4">Existing sales and purchases keep their original prices.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Default Selling Price <span class="text-danger">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                        <input type="number" wire:model="default_selling_price" min="0" step="any" class="w-full pl-12 pr-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    @error('default_selling_price') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Default Purchase Price <span class="text-danger">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                        <input type="number" wire:model="default_purchase_price" min="0" step="any" class="w-full pl-12 pr-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    @error('default_purchase_price') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-surface border border-border rounded-xl p-5">
            <h3 class="text-base font-semibold text-text-primary mb-4">Inventory</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Current Stock</label>
                    <input type="text" value="{{ \App\Support\Quantity::trim($product->current_stock) }} {{ $product->primaryUnit->name }}" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
                    <p class="text-xs text-text-muted mt-1">Stock changes only through sales, purchases, returns, or Add Stock.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-1">Low Stock Threshold</label>
                    <input type="number" wire:model="low_stock_threshold" min="0" step="any" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    @error('low_stock_threshold') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
            <a href="{{ route('products.show', ['id' => $product->id]) }}" class="btn-secondary sm:w-auto w-full text-center">Cancel</a>
            <button type="submit" class="btn-primary sm:w-auto w-full">Save Changes</button>
        </div>
    </form>
</div>

