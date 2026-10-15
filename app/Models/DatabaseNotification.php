<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification as BaseNotification;

class DatabaseNotification extends BaseNotification
{
    /**
     * Delete read alerts older than the given days to keep the table small.
     */
    public static function cleanupReadOlderThan(int $days): int
    {
        return static::whereNotNull('read_at')
            ->where('read_at', '<', now()->subDays($days))
            ->delete();
    }
}
