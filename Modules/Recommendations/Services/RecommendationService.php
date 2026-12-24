<?php
namespace Modules\Recommendations\Services;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class RecommendationService
{
    public function forUser(int $userId, int $limit = 8): Collection
    {
        $enabled = DB::table('user_recommendation_preferences')
            ->where('user_id', $userId)->value('personalization_enabled');
        if ($enabled === 0 || $enabled === '0' || $enabled === false) return collect();

        if (!Schema::hasTable('user_interests') || !Schema::hasTable('courses')) return collect();

        // Assumes Package 03's user_interests has user_id and category_id, and courses has category_id/status.
        $categoryIds = DB::table('user_interests')->where('user_id', $userId)->pluck('category_id');
        if ($categoryIds->isEmpty()) return collect();

        return DB::table('courses')
            ->whereIn('category_id', $categoryIds)
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->limit(max(1, min($limit, 24)))
            ->get()
            ->map(fn ($row) => (object) [
                'id' => $row->id,
                'title' => $row->title ?? 'Course',
                'slug' => $row->slug ?? null,
                'summary' => $row->summary ?? null,
                'reason' => 'Based on your selected interests',
            ]);
    }

    public function recordImpression(int $userId, string $type, int $itemId, ?string $reason = null): void
    {
        if (!in_array($type, ['course', 'article', 'event'], true)) return;
        DB::table('recommendation_impressions')->insert([
            'user_id' => $userId, 'item_type' => $type, 'item_id' => $itemId,
            'reason' => $reason, 'shown_on' => now()->toDateString(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
