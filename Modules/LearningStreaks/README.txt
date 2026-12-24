Package 85 – Learning streak tracking: records one row per user per calendar day and calculates current/longest streaks.
Package 86 – Weekly learning summary: private seven-day activity overview.
Package 87 – Admin learning activity insights: date-filtered aggregates and top active learners.

Integration note: tracking is intentionally explicit. Call app(Modules\LearningStreaks\Services\LearningStreakService::class)->record($userId, 'lesson') after a trusted learning action succeeds. Do not record a view on every page refresh. The unique user/date key means one active day per learner per date; activity_count counts successful record calls.
