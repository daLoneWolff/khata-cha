<div x-data="{
    sidebarOpen: $wire.entangle('sidebarOpen'),
    init() {
        if (window.innerWidth < 1024) { this.sidebarOpen = false; }
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && !this.sidebarOpen) { this.sidebarOpen = true; }
        });
    }
}" class="h-full flex flex-col">
    <!-- Sidebar Overlay for Mobile (sibling of sidebar so menu stays clickable above it) -->
    <div
        x-show="sidebarOpen"
        x-cloak
        x-transition:enter="transition ease-in-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in-out duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-30 bg-black/50 lg:hidden"
        @click="sidebarOpen = false"
    ></div>

    <!-- Sidebar -->
    <aside
        x-show="sidebarOpen" 
        x-transition:enter="transition ease-in-out duration-200"
        x-transition:enter-start="opacity-0 -translate-x-full"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in-out duration-200"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 -translate-x-full"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-surface border-r border-border flex flex-col lg:block"
        :class="{ 'w-64': sidebarOpen, 'w-20': !sidebarOpen }"
        style="width: 260px;"
    >
        <div class="flex flex-col h-full">
            <!-- Logo -->
            <div class="p-4 border-b border-border flex-shrink-0">
                <a href="{{ route('dashboard') }}" aria-label="Go to dashboard" class="block"><img src="{{ asset('images/logo.webp') }}" alt="Account Management System logo" class="h-10 w-auto max-w-full object-contain mx-auto rounded-lg"></a>
            </div>

            <!-- Navigation -->
            @include('livewire.layout.navigation', ['navItems' => $navItems, 'activeRoute' => $activeRoute, 'sidebarOpen' => $sidebarOpen])

            <!-- Shop Card Bottom -->
            <div class="p-3 border-t border-border flex-shrink-0">
                <div class="flex items-center gap-2 rounded-lg bg-surface-2/70 px-2.5 py-2">
                    <div class="w-6 h-6 bg-primary-light rounded flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <span class="flex-1 text-sm font-medium text-text-primary truncate">{{ auth()->user()?->shop?->name ?? 'Account Management System' }}</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col lg:ml-64" :class="{ 'lg:ml-20': !sidebarOpen }">
        <!-- Top Header -->
        <header class="sticky top-0 z-20 bg-surface/95 backdrop-blur-sm border-b border-border h-16 flex items-center justify-between px-4 lg:px-6">
            <!-- Left: Sidebar Toggle + Search -->
            <div class="flex items-center gap-4 flex-1">
                <button 
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 rounded-lg hover:bg-surface-2 text-text-secondary"
                    aria-label="Toggle sidebar"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Global Search -->
                <livewire:layout.global-search />
            </div>

            <!-- Right: Notifications, Theme, User -->
            <div class="flex items-center gap-1">
                <!-- Notifications -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button
                        @click.stop="open = !open"
                        class="relative p-2 rounded-lg hover:bg-surface-2 text-text-secondary transition-colors"
                        aria-label="Notifications"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if ($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-danger text-white text-xs font-medium rounded-full flex items-center justify-center">{{ $unreadCount }}</span>
                        @endif
                    </button>

                    <div
                        x-show="open"
                        x-cloak
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 transform -translate-y-1"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="fixed right-4 top-[4.5rem] w-96 max-w-[calc(100vw_-_2rem)] bg-surface border border-border rounded-lg shadow-lg overflow-hidden z-50"
                    >
                        <div class="p-3 border-b border-border flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-text-primary">Notifications</h3>
                            <button
                                @click="open = false"
                                wire:click="markAllNotificationsRead"
                                class="text-xs text-primary hover:underline"
                            >Mark all read</button>
                        </div>
                        <div class="max-h-96 overflow-y-auto scrollbar-thin">
                            @forelse ($notifications as $notification)
                                <a
                                    href="{{ $notification['url'] }}"
                                    wire:click="markNotificationRead('{{ $notification['id'] }}')"
                                    class="flex items-start gap-3 p-3 hover:bg-surface-2 transition-colors border-b border-border/50 last:border-0 {{ ! $notification['read'] ? 'bg-primary-vlight/50' : '' }}"
                                >
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 {{ $notification['icon'] === 'danger' ? 'bg-danger-bg text-danger' : 'bg-warning-bg text-warning' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-text-primary">{{ $notification['title'] }}</p>
                                        <p class="text-xs text-text-secondary mt-0.5">{{ $notification['description'] }}</p>
                                        <p class="text-xs text-text-muted mt-1">{{ $notification['time'] }}</p>
                                    </div>
                                    @if (! $notification['read'])
                                        <span class="w-2 h-2 bg-primary rounded-full flex-shrink-0 mt-2"></span>
                                    @endif
                                </a>
                            @empty
                                <div class="p-4 text-center text-text-muted text-sm">No notifications</div>
                            @endforelse
                        </div>
                        <div class="p-2 border-t border-border text-center">
                            <a href="/notifications" class="text-sm text-primary hover:underline">View all notifications</a>
                        </div>
                    </div>
                </div>

                <!-- Theme Toggle -->
                <button
                    x-data="{ dark: localStorage.getItem('khata-theme') === 'dark', toggle() { this.dark = !this.dark; document.documentElement.classList.toggle('dark', this.dark); localStorage.setItem('khata-theme', this.dark ? 'dark' : 'light'); } }"
                    x-init="document.documentElement.classList.toggle('dark', dark)"
                    @click="toggle()"
                    class="hidden sm:block p-2 rounded-lg hover:bg-surface-2 text-text-secondary transition-colors"
                    title="Toggle theme"
                    aria-label="Toggle theme"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" /><path d="M12 15C13.6569 15 15 13.6569 15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15Z" /><path d="M2 12L9 12" /><path d="M15 12L22 12" /></svg>
                </button>

                <!-- User Menu -->
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button
                        @click.stop="open = !open"
                        class="p-1.5 rounded-full hover:bg-surface-2 transition-colors"
                        aria-label="User menu"
                    >
                        <div class="w-8 h-8 bg-primary-light rounded-full flex items-center justify-center overflow-hidden">
                            @if (auth()->user()?->avatar_path)
                                <img src="{{ asset('storage/' . auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-primary text-sm font-medium">{{ collect(explode(' ', (string) auth()->user()?->name))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->implode('') }}</span>
                            @endif
                        </div>
                    </button>

                    <div
                        x-show="open"
                        x-cloak
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 transform -translate-y-1"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="absolute right-0 top-full mt-2 w-48 bg-surface border border-border rounded-lg shadow-lg overflow-hidden z-50"
                    >
                        <a href="{{ route('profile') }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Profile
                        </a>
                        <a href="{{ route('settings.shop') }}" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /></svg>
                            Settings
                        </a>
                        <hr class="my-1 border-border">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 w-full px-3 py-2 text-sm text-danger hover:bg-danger-bg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages / Toasts -->
        <div class="fixed bottom-4 right-4 left-4 sm:left-auto z-50 flex flex-col gap-2" id="toasts">
            @if(session('toast'))
                <div class="flex items-center gap-3 px-4 py-3 rounded-lg shadow-lg min-w-[300px] max-w-md animate-slide-in" 
                     :class="session('toast.type') === 'success' ? 'bg-success-bg text-success border border-success' : 'bg-danger-bg text-danger border border-danger'">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if(session('toast.type') === 'success')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        @endif
                    </svg>
                    <span class="text-sm font-medium" x-text="session('toast.message')"></span>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-4 lg:p-6 overflow-auto">
            {{ $slot }}
        </main>
    </div>
</div>
