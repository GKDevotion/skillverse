<?php
namespace Modules\LearningStreaks\Services;
use Carbon\CarbonImmutable;
use Modules\LearningStreaks\Models\UserLearningActivityDay;
class WeeklyLearningSummaryService
{
    public function forUser(int $userId): array
    {
        $end = CarbonImmutable::today(); $start = $end->subDays(6);
        $rows = UserLearningActivityDay::where('user_id',$userId)->whereBetween('activity_date',[$start->toDateString(),$end->toDateString()])->orderBy('activity_date')->get();
        $byDate = $rows->keyBy(fn($r) => $r->activity_date->toDateString());
        $days = []; for ($d=$start; $d->lte($end); $d=$d->addDay()) { $r=$byDate->get($d->toDateString()); $days[]=['date'=>$d,'count'=>$r?->activity_count ?? 0]; }
        return ['start'=>$start,'end'=>$end,'active_days'=>$rows->count(),'activity_count'=>(int)$rows->sum('activity_count'),'days'=>$days];
    }
}
