<?php
namespace Modules\LearningStreaks\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Modules\LearningStreaks\Models\UserLearningActivityDay;

class LearningStreakService
{
    public function record(int $userId, ?string $sourceType = null): UserLearningActivityDay
    {
        $today = now()->toDateString();
        return DB::transaction(function () use ($userId, $sourceType, $today) {
            $row = UserLearningActivityDay::query()->where('user_id', $userId)->whereDate('activity_date', $today)->lockForUpdate()->first();
            if ($row) {
                $row->increment('activity_count');
                if ($sourceType && !$row->source_type) $row->update(['source_type' => substr($sourceType, 0, 40)]);
                return $row->fresh();
            }
            return UserLearningActivityDay::create(['user_id' => $userId, 'activity_date' => $today, 'activity_count' => 1, 'source_type' => $sourceType ? substr($sourceType, 0, 40) : null]);
        });
    }

    public function summary(int $userId): array
    {
        $dates = UserLearningActivityDay::query()->where('user_id', $userId)->orderBy('activity_date')->pluck('activity_date')->map(fn($d) => CarbonImmutable::parse($d)->toDateString())->all();
        $set = array_fill_keys($dates, true);
        $today = CarbonImmutable::today();
        $current = 0;
        $cursor = isset($set[$today->toDateString()]) ? $today : $today->subDay();
        while (isset($set[$cursor->toDateString()])) { $current++; $cursor = $cursor->subDay(); }
        $longest = 0; $run = 0; $previous = null;
        foreach ($dates as $date) {
            $day = CarbonImmutable::parse($date);
            $run = ($previous && $previous->addDay()->equalTo($day)) ? $run + 1 : 1;
            $longest = max($longest, $run); $previous = $day;
        }
        return ['current_streak' => $current, 'longest_streak' => $longest, 'active_days' => count($dates), 'active_today' => isset($set[$today->toDateString()])];
    }
}
