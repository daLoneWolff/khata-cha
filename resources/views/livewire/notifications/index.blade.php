<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-text-primary">Notifications</h1>
        @if ($unreadCount > 0)
            <span class="text-sm text-text-secondary">{{ $unreadCount }} unread</span>
        @endif
    </div>

    <div class="bg-surface border border-border rounded-lg overflow-hidden">
        <div class="p-4 border-b border-border flex items-center justify-between">
            <h2 class="text-lg font-semibold text-text-primary">All Notifications</h2>
            <button wire:click="markAllRead" class="btn-secondary text-sm">Mark all read</button>
        </div>
        <div class="divide-y divide-border">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data;
                    $category = $data['category'] ?? '';
                    $isDanger = in_array($category, ['OUT_OF_STOCK', 'CUSTOMER_OVERDUE', 'SUPPLIER_OVERDUE']);
                    $isUnread = $notification->read_at === null;
                @endphp
                <a href="{{ $data['url'] ?? '#' }}" class="block p-4 hover:bg-surface-2 transition-colors border-b border-border/50 {{ $isUnread ? ($isDanger ? 'bg-danger-bg/50' : 'bg-warning-bg/50') : '' }}">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 {{ $isDanger ? 'bg-danger-bg text-danger' : 'bg-warning-bg text-warning' }} rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-text-primary">{{ $data['title'] ?? 'Notice' }}</p>
                            <p class="text-xs text-text-secondary mt-0.5">{{ $data['description'] ?? '' }}</p>
                            <p class="text-xs text-text-muted mt-1">{{ $notification->created_at->format('H:i') }}</p>
                        </div>
                        @if ($isUnread)
                            <span class="w-2 h-2 bg-primary rounded-full flex-shrink-0 mt-2"></span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="p-10 text-center">
                    <p class="text-base font-semibold text-text-primary">All clear</p>
                    <p class="text-sm text-text-secondary mt-1">No dues, overdues, or stock alerts right now.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

