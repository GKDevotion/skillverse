<?php

namespace Modules\Notifications\Services;

use Illuminate\Support\Facades\DB;
use Modules\Notifications\Models\SkillVerseNotification;
use Modules\Notifications\Models\NotificationPreference;

class NotificationService
{
    public function sendInApp(int $userId, string $type, string $title, string $message, ?string $actionUrl = null, array $data = []): ?SkillVerseNotification
    {
        $preference = NotificationPreference::query()
            ->where('user_id', $userId)
            ->where('channel', 'in_app')
            ->where('notification_type', $type)
            ->value('enabled');

        if ($preference === false || $preference === 0 || $preference === '0') {
            return null;
        }

        return SkillVerseNotification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'data' => $data,
        ]);
    }

    public function markAllRead(int $userId): int
    {
        return SkillVerseNotification::query()
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
