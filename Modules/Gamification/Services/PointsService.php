<?php

namespace Modules\Gamification\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\Gamification\Models\PointTransaction;
use Modules\Gamification\Models\Badge;

class PointsService
{
    public function award(User $user, int $points, string $sourceType, string $sourceReference, ?string $description = null): ?PointTransaction
    {
        if ($points <= 0) return null;

        return DB::transaction(function () use ($user, $points, $sourceType, $sourceReference, $description) {
            $existing = PointTransaction::where('user_id', $user->id)
                ->where('source_type', $sourceType)
                ->where('source_reference', $sourceReference)
                ->first();

            if ($existing) return null;

            $transaction = PointTransaction::create([
                'user_id' => $user->id,
                'points' => $points,
                'source_type' => $sourceType,
                'source_reference' => $sourceReference,
                'description' => $description,
            ]);

            $this->awardEligibleBadges($user);
            return $transaction;
        });
    }

    public function totalFor(User $user): int
    {
        return (int) PointTransaction::where('user_id', $user->id)->sum('points');
    }

    private function awardEligibleBadges(User $user): void
    {
        $total = $this->totalFor($user);
        $eligible = Badge::where('is_active', true)->where('points_threshold', '<=', $total)->get();

        foreach ($eligible as $badge) {
            $user->badges()->syncWithoutDetaching([
                $badge->id => ['awarded_at' => now(), 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
}
