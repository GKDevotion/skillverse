<?php
namespace Modules\ContentViews\Services;

use Illuminate\Support\Facades\DB;
use Modules\ContentViews\Models\ContentViewEvent;

class ContentViewService
{
    private const TYPES = ['article', 'course', 'resource', 'event', 'challenge'];

    public function record(?int $userId, string $type, int $contentId): bool
    {
        if (!in_array($type, self::TYPES, true) || $contentId < 1) return false;
        // Avoid inflating counts from repeated refreshes: one event per user/content per 30 minutes.
        $recent = ContentViewEvent::query()
            ->where('content_type', $type)->where('content_id', $contentId)
            ->where('viewed_at', '>=', now()->subMinutes(30));
        $userId === null ? $recent->whereNull('user_id') : $recent->where('user_id', $userId);
        if ($recent->exists()) return false;
        ContentViewEvent::create(['user_id' => $userId, 'content_type' => $type, 'content_id' => $contentId, 'viewed_at' => now()]);
        return true;
    }
}
