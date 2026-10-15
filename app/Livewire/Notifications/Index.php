<?php

namespace App\Livewire\Notifications;

use App\Support\NotificationService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public function markAllRead()
    {
        auth()->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function render()
    {
        $user = auth()->user();
        NotificationService::syncFor($user);

        $notifications = $user->notifications()->latest()->get();

        return view('livewire.notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => $user->notifications()->whereNull('read_at')->count(),
        ]);
    }
}
