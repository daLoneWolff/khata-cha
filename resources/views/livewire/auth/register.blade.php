<div class="bg-surface border border-border rounded-xl p-6 sm:p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-text-primary">Create your account</h1>
    <p class="text-sm text-text-secondary mt-1 mb-6">One account, one shop. Free to start.</p>

    <form wire:submit="register" class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-text-primary mb-1">Your name <span class="text-danger">*</span></label>
            <input type="text" id="name" wire:model="name" autocomplete="name" autofocus
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="Ram Sharma">
            @error('name') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="shop_name" class="block text-sm font-medium text-text-primary mb-1">Shop name <span class="text-danger">*</span></label>
            <input type="text" id="shop_name" wire:model="shop_name"
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="ABC Kirana Store">
            @error('shop_name') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-text-primary mb-1">Email <span class="text-danger">*</span></label>
            <input type="email" id="email" wire:model="email" autocomplete="username"
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="you@example.com">
            @error('email') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-text-primary mb-1">Phone <span class="text-text-muted font-normal">(optional)</span></label>
            <input type="text" id="phone" wire:model="phone" autocomplete="tel"
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="98XXXXXXXX">
            @error('phone') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-text-primary mb-1">Password <span class="text-danger">*</span></label>
                <input type="password" id="password" wire:model="password" autocomplete="new-password"
                    class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                    placeholder="Min. 8 characters">
                @error('password') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-text-primary mb-1">Confirm <span class="text-danger">*</span></label>
                <input type="password" id="password_confirmation" wire:model="password_confirmation" autocomplete="new-password"
                    class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                    placeholder="Repeat password">
            </div>
        </div>

        <button type="submit" class="btn-primary w-full">Create account</button>
    </form>

    <p class="text-sm text-text-secondary text-center mt-6">
        Already registered?
        <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">Log in</a>
    </p>
</div>

