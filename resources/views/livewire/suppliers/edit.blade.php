<div class="space-y-6" x-data="{ name: 'ABC Distributors', phone: '9851000001', errors: [] }">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-text-primary">Edit Supplier</h1>
            <p class="text-text-secondary mt-1">Past purchases and payments keep their original details.</p>
        </div>
        <a href="{{ route('suppliers.index') }}" class="btn-secondary">Back to Suppliers</a>
    </div>

    <div x-show="errors.length" x-cloak class="bg-danger-bg/60 border border-danger/30 rounded-xl p-4">
        <p class="text-sm font-semibold text-danger mb-1">Unable to save supplier.</p>
        <ul class="list-disc list-inside text-sm text-danger">
            <template x-for="e in errors" :key="e"><li x-text="e"></li></template>
        </ul>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Name <span class="text-danger">*</span></label>
                <input type="text" x-model="name" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Phone <span class="text-danger">*</span></label>
                <input type="text" x-model="phone" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Address <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="text" value="Kalimati, Kathmandu" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Note <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="text" value="Delivers on Mondays" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Photo <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="file" accept="image/*" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-sm text-text-secondary file:mr-3 file:px-3 file:py-1 file:rounded-lg file:border-0 file:bg-primary-vlight file:text-primary file:text-sm file:font-medium">
                <p class="text-xs text-text-muted mt-1">No photo saved yet.</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
        <a href="{{ route('suppliers.show', ['id' => 1]) }}" class="btn-secondary sm:w-auto w-full">Cancel</a>
        <button type="button" @click="errors = []; if (!name.trim()) errors.push('Name is required.'); if (!phone.trim()) errors.push('Phone is required.'); if (!errors.length) window.location.href = '{{ route('suppliers.show', ['id' => 1]) }}'; else window.scrollTo({ top: 0, behavior: 'smooth' });" class="btn-primary sm:w-auto w-full">Save Changes</button>
    </div>
</div>