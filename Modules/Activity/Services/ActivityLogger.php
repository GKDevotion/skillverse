<?php

namespace Modules\Activity\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Modules\Activity\Models\UserActivityEvent;

class ActivityLogger
{
    public function record(
        string $eventType,
        string $title,
        ?string $description = null,
        ?string $targetType = null,
        ?int $targetId = null,
        array $metadata = []
    ): ?UserActivityEvent {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        // Store only explicitly supplied, non-sensitive metadata. Never pass passwords,
        // tokens, private message bodies, payment details or raw request payloads.
        return UserActivityEvent::create([
            'user_id' => $user->id,
            'event_type' => Str::limit($eventType, 60, ''),
            'title' => Str::limit($title, 180, ''),
            'description' => $description ? Str::limit($description, 500, '') : null,
            'target_type' => $targetType ? Str::limit($targetType, 40, '') : null,
            'target_id' => $targetId,
            'metadata' => $metadata ?: null,
        ]);
    }
}
