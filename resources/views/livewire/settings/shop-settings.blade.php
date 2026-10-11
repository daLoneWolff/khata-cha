<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Shop Settings</h1>
        <p class="text-text-secondary mt-1">Your shop identity, shown across the app.</p>
    </div>

    <div class="bg-white border border-border rounded-xl p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Shop Name <span class="text-danger">*</span></label>
                <input type="text" value="ABC Kirana Store" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Phone</label>
                <input type="text" value="9851000001" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-text-primary mb-1">Address</label>
                <input type="text" value="New Road, Kathmandu" class="w-full px-3 py-2 bg-white border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Currency</label>
                <input type="text" value="NPR" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Timezone</label>
                <input type="text" value="Asia/Kathmandu" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
            </div>
        </div>
        <p class="text-xs text-text-muted mt-4">Currency and timezone are system configuration and cannot be changed.</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-2 sm:justify-end">
        <a href="{{ route('settings.shop') }}" class="btn-primary sm:w-auto w-full">Save Changes</a>
    </div>
</div>