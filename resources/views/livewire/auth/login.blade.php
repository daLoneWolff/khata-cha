<div class="bg-surface border border-border rounded-xl p-6 sm:p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-text-primary">Welcome back</h1>
    <p class="text-sm text-text-secondary mt-1 mb-6">Log in to manage your shop.</p>

    <form wire:submit="login" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-text-primary mb-1">Email</label>
            <input type="email" id="email" wire:model="email" autocomplete="username" autofocus
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="you@example.com">
            @error('email') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-sm font-medium text-text-primary">Password</label>
                <a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">Forgot password?</a>
            </div>
            <input type="password" id="password" wire:model="password" autocomplete="current-password"
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="••••••••">
            @error('password') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-text-secondary">
            <input type="checkbox" wire:model="remember" class="w-4 h-4 rounded border-border text-primary focus:ring-primary">
            Remember me
        </label>

        <button type="submit" class="btn-primary w-full">Log in</button>
    </form>

    <p class="text-sm text-text-secondary text-center mt-6">
        No account yet?
        <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">Create one</a>
    </p>
</div>

