<div x-data="{ 
    sidebarOpen: $wire.entangle('sidebarOpen'),
    searchOpen: $wire.entangle('searchOpen'),
    showNotificationDropdown: $wire.entangle('showNotificationDropdown'),
    showUserDropdown: $wire.entangle('showUserDropdown'),
    closeDropdowns() {
        this.showNotificationDropdown = false;
        this.showUserDropdown = false;
    },
    init() {
        if (window.innerWidth < 1024) { this.sidebarOpen = false; }
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && !this.sidebarOpen) { this.sidebarOpen = true; }
        });
    }
}" class="h-full flex flex-col" @click.outside="closeDropdowns()">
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
        class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-border flex flex-col lg:block"
        :class="{ 'w-64': sidebarOpen, 'w-20': !sidebarOpen }"
        style="width: 260px;"
    >
        <div class="flex flex-col h-full">
            <!-- Logo -->
            <div class="p-4 border-b border-border flex-shrink-0">
                <a href="{{ route('dashboard') }}" aria-label="Go to dashboard" class="block"><img src="{{ asset('images/logo.png') }}" alt="Khata-cha logo" class="w-full h-auto rounded-xl"></a>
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
                    <span class="flex-1 text-sm font-medium text-text-primary truncate">ABC Kirana Store</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col lg:ml-64" :class="{ 'lg:ml-20': !sidebarOpen }">
        <!-- Top Header -->
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-sm border-b border-border h-16 flex items-center justify-between px-4 lg:px-6">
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
                <div class="relative flex-1 min-w-0 max-w-xl mx-auto" x-data="{ 
                    searchQuery: $wire.entangle('searchQuery'),
                    searchOpen: $wire.entangle('searchOpen'),
                    searchResults: $wire.entangle('searchResults'),
                    selectedIndex: -1,
                    closeSearch() { this.searchOpen = false; },
                    get groupedResults() {
                        const groups = {};
                        (this.searchResults || []).forEach(function (item) {
                            (groups[item.type] = groups[item.type] || []).push(item);
                        });
                        return Object.keys(groups).map(function (type) { return { type: type, items: groups[type] }; });
                    },
                    handleKeydown(e) {
                        if (e.key === 'Escape') { this.closeSearch(); }
                        if (e.key === 'ArrowDown') { this.selectedIndex = Math.min(this.selectedIndex + 1, this.searchResults.length - 1); }
                        if (e.key === 'ArrowUp') { this.selectedIndex = Math.max(this.selectedIndex - 1, -1); }
                        if (e.key === 'Enter' && this.selectedIndex >= 0) { console.log('Navigate to', this.searchResults[this.selectedIndex]); }
                    }
                }">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input 
                            type="text" 
                            x-model="searchQuery" 
                            @focus="searchOpen = true"
                            @keydown="handleKeydown($event)"
                            @input="searchOpen = true"
                            placeholder="Search..."
                            class="w-full min-w-0 pl-10 pr-4 py-2 bg-surface-2 border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
                        >

                    </div>

                    <!-- Search Results Dropdown -->
                    <div
                        x-show="searchOpen && searchResults.length > 0"
                        x-cloak
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 transform -translate-y-1"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="absolute top-full left-0 right-0 mt-2 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-50"
                    >
                        <template x-for="group in groupedResults" :key="group.type">
                            <div class="p-2 border-b border-border/50 last:border-0">
                                <p class="text-xs font-semibold text-text-muted uppercase tracking-wider px-3 py-1" x-text="group.type"></p>
                                <template x-for="item in group.items" :key="item.id">
                                    <a 
                                        href="#" 
                                        class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-2 transition-colors"
                                        @click.prevent="searchOpen = false"
                                    >
                                        <div class="w-8 h-8 rounded-lg flex items-center justify-center" :class="item.type === 'Product' ? 'bg-primary-light text-primary' : (item.type === 'Customer' ? 'bg-success-bg text-success' : 'bg-warning-bg text-warning')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <template x-if="item.type === 'Product'"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></template>
                                                <template x-if="item.type === 'Customer'"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></template>
                                                <template x-if="item.type === 'Supplier'"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></template>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-text-primary truncate" x-text="item.name"></p>
                                            <p class="text-xs text-text-muted truncate" x-text="item.code || item.phone"></p>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </template>
                        <template x-if="searchResults.length === 0 && searchQuery.length >= 2">
                            <div class="p-4 text-center text-text-muted text-sm">No results found</div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Right: Notifications, Theme, User -->
            <div class="flex items-center gap-1">
                <!-- Notifications -->
                <div class="relative" x-data="{ showDropdown: $wire.entangle('showNotificationDropdown'), notifications: @js($notifications), unreadCount: {{ (int) $unreadCount }} }">
                    <button 
                        @click="showDropdown = !showDropdown" 
                        class="relative p-2 rounded-lg hover:bg-surface-2 text-text-secondary transition-colors"
                        aria-label="Notifications"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span x-show="unreadCount > 0" x-cloak class="absolute -top-1 -right-1 w-5 h-5 bg-danger text-white text-xs font-medium rounded-full flex items-center justify-center" x-text="unreadCount"></span>
                    </button>

                    <div
                        x-show="showDropdown"
                        x-cloak
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 transform -translate-y-1"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="fixed right-4 top-[4.5rem] w-96 max-w-[calc(100vw_-_2rem)] bg-white border border-border rounded-lg shadow-lg overflow-hidden z-50"
                        @click.outside="showDropdown = false"
                    >
                        <div class="p-3 border-b border-border flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-text-primary">Notifications</h3>
                            <button 
                                @click="showDropdown = false" 
                                wire:click="markAllNotificationsRead"
                                class="text-xs text-primary hover:underline"
                            >Mark all read</button>
                        </div>
                        <div class="max-h-96 overflow-y-auto scrollbar-thin">
                            <template x-for="notification in notifications" :key="notification.id">
                                <a 
                                    href="#" 
                                    class="flex items-start gap-3 p-3 hover:bg-surface-2 transition-colors border-b border-border/50 last:border-0"
                                    :class="{ 'bg-primary-vlight/50': !notification.read }"
                                    @click.prevent="showDropdown = false; $wire.markNotificationRead(notification.id)"
                                >
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0" :class="notification.icon === 'warning' ? 'bg-warning-bg text-warning' : (notification.icon === 'danger' ? 'bg-danger-bg text-danger' : 'bg-primary-light text-primary')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <template x-if="notification.icon === 'warning'"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></template>
                                            <template x-if="notification.icon === 'danger'"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></template>
                                            <template x-if="notification.icon !== 'warning' && notification.icon !== 'danger'"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></template>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-text-primary" x-text="notification.title"></p>
                                        <p class="text-xs text-text-secondary mt-0.5" x-text="notification.description"></p>
                                        <p class="text-xs text-text-muted mt-1" x-text="notification.time"></p>
                                    </div>
                                    <span x-show="!notification.read" x-cloak class="w-2 h-2 bg-primary rounded-full flex-shrink-0 mt-2"></span>
                                </a>
                            </template>
                            <template x-if="notifications.length === 0">
                                <div class="p-4 text-center text-text-muted text-sm">No notifications</div>
                            </template>
                        </div>
                        <div class="p-2 border-t border-border text-center">
                            <a href="/notifications" class="text-sm text-primary hover:underline">View all notifications</a>
                        </div>
                    </div>
                </div>

                <!-- Theme Toggle (placeholder) -->
                <button class="hidden sm:block p-2 rounded-lg hover:bg-surface-2 text-text-secondary transition-colors" title="Toggle theme">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    </svg>
                </button>

                <!-- User Menu -->
                <div class="relative" x-data="{ showDropdown: $wire.entangle('showUserDropdown') }">
                    <button 
                        @click="showDropdown = !showDropdown" 
                        class="flex items-center gap-2 p-1.5 pr-3 rounded-lg hover:bg-surface-2 transition-colors"
                        aria-label="User menu"
                    >
                        <div class="w-8 h-8 bg-primary-light rounded-full flex items-center justify-center">
                            <span class="text-primary text-sm font-medium">RS</span>
                        </div>
                        <span class="hidden sm:block text-sm font-medium text-text-primary">Ram Sharma</span>
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="showDropdown"
                        x-cloak
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 transform -translate-y-1"
                        x-transition:enter-end="opacity-100 transform translate-y-0"
                        class="absolute right-0 top-full mt-2 w-48 bg-white border border-border rounded-lg shadow-lg overflow-hidden z-50"
                        @click.outside="showDropdown = false"
                    >
                        <a href="#" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Profile
                        </a>
                        <a href="#" class="flex items-center gap-2 px-3 py-2 text-sm text-text-primary hover:bg-surface-2">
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