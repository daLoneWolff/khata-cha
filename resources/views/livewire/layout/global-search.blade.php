<div class="relative flex-1 min-w-0 max-w-xl mx-auto" @click.outside="$wire.clearSearch()" @keydown.escape="$wire.clearSearch()">
    <div class="relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input
            id="global-search-input"
            type="text"
            wire:model.live.debounce.400ms="searchQuery"
            placeholder="Search..."
            class="w-full min-w-0 pl-10 pr-4 py-2 bg-surface-2 border border-border rounded-lg text-text-primary placeholder-text-muted focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all"
        >

    </div>

    <!-- Search Results Dropdown -->
    @if ($searchOpen && count($this->groupedResults()))
        <div class="absolute top-full left-0 right-0 mt-2 bg-surface border border-border rounded-lg shadow-lg overflow-hidden z-50">
            @foreach ($this->groupedResults() as $group)
                <div class="p-2 border-b border-border/50 last:border-0">
                    <p class="text-xs font-semibold text-text-muted uppercase tracking-wider px-3 py-1">{{ $group['type'] }}</p>
                    @foreach ($group['items'] as $item)
                        <a
                            href="{{ $item['url'] }}"
                            class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-surface-2 transition-colors"
                        >
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $item['type'] === 'Product' ? 'bg-primary-light text-primary' : ($item['type'] === 'Customer' ? 'bg-success-bg text-success' : 'bg-warning-bg text-warning') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if ($item['type'] === 'Product')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    @elseif ($item['type'] === 'Customer')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    @endif
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-text-primary truncate">{{ $item['name'] }}</p>
                                <p class="text-xs text-text-muted truncate">{{ $item['sub'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    @elseif ($searchOpen)
        <div class="absolute top-full left-0 right-0 mt-2 bg-surface border border-border rounded-lg shadow-lg overflow-hidden z-50">
            <div class="p-4 text-center text-text-muted text-sm">No results found</div>
        </div>
    @endif
</div>

