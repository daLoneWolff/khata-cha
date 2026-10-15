<div class="bg-surface border border-border rounded-xl p-6 sm:p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-text-primary">Choose a new password</h1>
    <p class="text-sm text-text-secondary mt-1 mb-6">Minimum 8 characters.</p>

    <form wire:submit="resetPassword" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-text-primary mb-1">Email</label>
            <input type="email" id="email" wire:model="email" autocomplete="username" autofocus
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="you@example.com">
            @error('email') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-text-primary mb-1">New password</label>
                <input type="password" id="password" wire:model="password" autocomplete="new-password"
                    class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                    placeholder="Min. 8 characters">
                @error('password') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-text-primary mb-1">Confirm</label>
                <input type="password" id="password_confirmation" wire:model="password_confirmation" autocomplete="new-password"
                    class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                    placeholder="Repeat password">
            </div>
        </div>

        <button type="submit" class="btn-primary w-full">Reset password</button>
    </form>
</div>

