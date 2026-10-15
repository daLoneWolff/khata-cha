@php
    $currentRoute = request()->route()?->getName() ?? 'dashboard';
    $openGroup = '';
    foreach ($navItems as $navParent) {
        foreach ($navParent['children'] ?? [] as $navChild) {
            if (($navChild['route'] ?? null) === $activeRoute) { $openGroup = $navParent['name']; break 2; }
        }
    }
@endphp
<nav class="flex-1 overflow-y-auto p-3 space-y-1" x-data="{ openGroups: { '{{ $openGroup }}': true } }">
    @foreach($navItems as $group)
        @php($groupActive = $currentRoute === $group['route'] || collect($group['children'] ?? [])->contains('route', $currentRoute))
        <div>
            @if($group['children'] ?? false)
                <div class="group">
                    <button 
                        @click="openGroups['{{ $group['name'] }}'] = !openGroups['{{ $group['name'] }}']"
                        class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                            {{ $groupActive ? 'bg-primary-light text-primary' : 'text-text-secondary hover:bg-surface-2' }}"
                        :aria-expanded="openGroups['{{ $group['name'] }}']"
                    >
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $group['icon'] }}"></path>
                        </svg>
                        <span class="flex-1 text-left truncate">{{ $group['name'] }}</span>
                        <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="{ 'rotate-90': openGroups['{{ $group['name'] }}'] }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div
                        x-show="openGroups['{{ $group['name'] }}']"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="mt-1 ml-4 border-l-2 border-border/50 pl-3"
                    >
                        @foreach($group['children'] as $child)
                            <a 
                                href="{{ route($child['route']) }}" 
                                class="block px-3 py-1.5 rounded-lg text-sm transition-colors
                                    {{ $currentRoute === $child['route'] ? 'bg-primary-light text-primary' : 'text-text-secondary hover:bg-surface-2' }}"
                            >{{ $child['name'] }}</a>
                        @endforeach
                    </div>
                </div>
            @else
                <a 
                    href="{{ route($group['route']) }}" 
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                        {{ $groupActive ? 'bg-primary-light text-primary' : 'text-text-secondary hover:bg-surface-2' }}"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $group['icon'] }}"></path>
                    </svg>
                    <span class="flex-1 text-left truncate">{{ $group['name'] }}</span>
                </a>
            @endif
        </div>
    @endforeach

    <!-- Collapsed sidebar tooltips -->
    <div x-show="!sidebarOpen" x-cloak x-transition class="fixed left-20 top-0 bottom-0 w-48 bg-surface border-r border-border z-50 hidden lg:block p-2 overflow-y-auto" style="margin-left: -2px;">
        @foreach($navItems as $group)
            @php($groupActive = $currentRoute === $group['route'] || collect($group['children'] ?? [])->contains('route', $currentRoute))
            <div class="relative group">
                <button 
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors
                        {{ $groupActive ? 'bg-primary-light text-primary' : 'text-text-secondary hover:bg-surface-2' }}"
                >
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $group['icon'] }}"></path>
                    </svg>
                    <span class="truncate">{{ $group['name'] }}</span>
                </button>
                @if($group['children'] ?? false)
                    <div class="absolute left-full top-0 ml-2 w-56 bg-surface border border-border rounded-lg shadow-lg py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-150 z-50">
                        @foreach($group['children'] as $child)
                            <a 
                                href="{{ route($child['route']) }}" 
                                class="block px-3 py-2 text-sm transition-colors
                                    {{ $currentRoute === $child['route'] ? 'bg-primary-light text-primary' : 'text-text-secondary hover:bg-surface-2' }}"
                            >{{ $child['name'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</nav>

