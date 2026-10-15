<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Add Expense</h1>
            <p class="text-text-secondary mt-1">Paid operating expenses only — they never create supplier dues.</p>
        </div>
        <a href="{{ route('expenses.index') }}" class="btn-secondary">Back to Expenses</a>
    </div>

    @if ($errors->any())
        <div class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
            <p class="text-sm font-semibold text-danger mb-1">Unable to save expense.</p>
            <ul class="list-disc list-inside text-sm text-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-surface border border-border rounded-xl p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Category <span class="text-danger">*</span></label>
                <select wire:model="category_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Select category...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Amount <span class="text-danger">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-text-muted">NPR</span>
                    <input type="number" wire:model="amount" min="0" step="any" placeholder="0.00" class="w-full pl-12 pr-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Payment Method <span class="text-danger">*</span></label>
                <select wire:model="method_id" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                    @foreach ($methods as $method)
                        <option value="{{ $method->id }}">{{ $method->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Date <span class="text-danger">*</span></label>
                <input type="date" wire:model="expense_date" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-text-primary mb-1">Note <span class="text-text-muted font-normal">(optional)</span></label>
                <textarea rows="2" wire:model="note" placeholder="e.g. Monthly electricity bill" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
        <a href="{{ route('expenses.index') }}" class="btn-secondary sm:w-auto w-full text-center">Cancel</a>
        <button type="button" wire:click="save" class="btn-primary sm:w-auto w-full">Save Expense</button>
    </div>
</div>

