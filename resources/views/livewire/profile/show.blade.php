<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-text-primary">Profile</h1>
        <p class="text-text-secondary mt-1">Your account details for this shop.</p>
    </div>

    <form wire:submit="saveProfile" class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Profile Information</h3>
        @if (session('profile_saved'))
            <div class="bg-success-bg/60 border border-success/30 rounded-lg px-4 py-3 mb-4">
                <p class="text-sm text-success">{{ session('profile_saved') }}</p>
            </div>
        @endif
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="flex items-center gap-4 sm:col-span-2">
            <div class="w-16 h-16 rounded-full bg-primary-light text-primary flex items-center justify-center text-lg font-semibold shrink-0 overflow-hidden">
                @if ($user->avatar_path)
                    <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                    {{ collect(explode(' ', (string) $user->name))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}
                @endif
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-text-primary mb-1">Photo <span class="text-text-muted font-normal">(optional)</span></label>
                <input type="file" wire:model="avatar" accept="image/*" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-sm text-text-secondary file:mr-3 file:px-3 file:py-1 file:rounded-lg file:border-0 file:bg-primary-vlight file:text-primary file:text-sm file:font-medium">
                @error('avatar') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Name <span class="text-danger">*</span></label>
                <input type="text" wire:model="name" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                @error('name') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Phone</label>
                <input type="text" wire:model="phone" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                @error('phone') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-text-primary mb-1">Email</label>
                <input type="text" value="{{ $user->email }}" disabled class="w-full px-3 py-2 bg-surface-2 border border-border rounded-lg text-text-secondary">
                <p class="text-xs text-text-muted mt-1">Email identifies your account and cannot be changed here.</p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:justify-end mt-5">
            <button type="submit" class="btn-primary sm:w-auto w-full">Save Profile</button>
        </div>
    </form>

    <form wire:submit="savePassword" class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-4">Change Password</h3>
        @if (session('password_saved'))
            <div class="bg-success-bg/60 border border-success/30 rounded-xl px-4 py-3 mb-4">
                <p class="text-sm text-success">{{ session('password_saved') }}</p>
            </div>
        @endif
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Current Password <span class="text-danger">*</span></label>
                <input type="password" wire:model="current_password" autocomplete="current-password" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                @error('current_password') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">New Password <span class="text-danger">*</span></label>
                <input type="password" wire:model="password" autocomplete="new-password" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                @error('password') <p class="text-sm text-danger mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-text-primary mb-1">Confirm <span class="text-danger">*</span></label>
                <input type="password" wire:model="password_confirmation" autocomplete="new-password" class="w-full px-3 py-2 bg-surface border border-border rounded-lg text-text-primary focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:justify-end mt-5">
            <button type="submit" class="btn-primary sm:w-auto w-full">Change Password</button>
        </div>
    </form>

    <div class="bg-surface border border-border rounded-xl p-5">
        <h3 class="text-base font-semibold text-text-primary mb-1">Log Out</h3>
        <p class="text-sm text-text-secondary mb-4">Sign out of Account Management System on this device.</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-danger sm:w-auto w-full">Log Out</button>
        </form>
    </div>
</div>

