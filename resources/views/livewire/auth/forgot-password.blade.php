<div class="bg-surface border border-border rounded-xl p-6 sm:p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-text-primary">Reset password</h1>
    <p class="text-sm text-text-secondary mt-1 mb-6">Enter your account email and we'll send you a reset link.</p>

    @if ($status)
        <div class="bg-success-bg/60 border border-success/30 rounded-lg px-4 py-3 mb-4">
            <p class="text-sm text-success">{{ $status }}</p>
        </div>
    @endif

    <form wire:submit="sendLink" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-text-primary mb-1">Email</label>
            <input type="email" id="email" wire:model="email" autocomplete="username" autofocus
                class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary"
                placeholder="you@example.com">
            @error('email') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Send reset link</button>
    </form>

    <p class="text-sm text-text-secondary text-center mt-6">
        <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">Back to log in</a>
    </p>
</div>

