<?php

namespace App\Services;

use App\Models\ActionHistory;
use App\Models\User;

class AuditService
{
    public function log(?User $user, string $actionType, string $summary): ActionHistory
    {
        return ActionHistory::create([
            'user_id' => $user?->id,
            'action_type' => $actionType,
            'summary' => $summary,
        ]);
    }

    public static function record(?User $user, string $actionType, string $summary): ActionHistory
    {
        return app(self::class)->log($user, $actionType, $summary);
    }
}
