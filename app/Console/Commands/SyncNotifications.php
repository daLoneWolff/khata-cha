<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\NotificationService;
use Illuminate\Console\Command;

class SyncNotifications extends Command
{
    protected $signature = 'notifications:sync';

    protected $description = 'Generate due, overdue, and stock alerts for every shop, and clean up old read alerts.';

    public function handle(): int
    {
        $count = 0;

        User::whereHas('shop')->chunkById(100, function ($users) use (&$count) {
            foreach ($users as $user) {
                NotificationService::syncFor($user);
                $count++;
            }
        });

        $deleted = \App\Models\DatabaseNotification::cleanupReadOlderThan(30);

        $this->info("Synced notifications for {$count} shops. Cleaned up {$deleted} old read alerts.");

        return self::SUCCESS;
    }
}
