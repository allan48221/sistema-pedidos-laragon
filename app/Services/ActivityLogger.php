<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityLogger
{
    public static function log(string $action, string $description): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        ActivityLog::create([
            'store_id' => $user->store_id,
            'user_id' => $user->id,
            'user_name' => $user->name . ' (' . $user->roleLabel() . ')',
            'action' => $action,
            'description' => $description,
        ]);
    }
}