<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Add Customer</h1>
            <p class="text-text-secondary mt-1">Customers are people or shops that buy on credit.</p>
        </div>
        <a href="{{ route('customers.index') }}" class="btn-secondary">Back to Customers</a>
    </div>

    <form wire:submit="save" class="bg-surface border border-border rounded-xl p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Name <span class="text-danger">*</span></label>
                <input type="text" wire:model="name" placeholder="e.g. Ramesh Thapa" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                @error('name') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Phone <span class="text-danger">*</span></label>
                <input type="text" wire:model="phone" placeholder="e.g. 9841000001" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                <p class="text-xs text-text-muted mt-1">Used to identify the customer on credit sales.</p>
                @error('phone') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Address <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="text" wire:model="address" placeholder="e.g. New Road, Kathmandu" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                @error('address') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Note <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="text" wire:model="note" placeholder="e.g. Pays every Saturday" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                @error('note') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Photo <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="file" wire:model="photo" accept="image/*" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-secondary file:mr-3 file:px-3 file:py-1 file:rounded-lg file:border-0 file:bg-primary-vlight file:text-primary file:text-sm file:font-medium">
                @error('photo') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 sm:justify-end mt-5">
            <a href="{{ route('customers.index') }}" class="btn-secondary sm:w-auto w-full text-center">Cancel</a>
            <button type="submit" class="btn-primary sm:w-auto w-full">Save Customer</button>
        </div>
    </form>
</div>

