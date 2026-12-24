<?php

namespace Modules\Challenges\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Challenges\Models\DailyChallenge;
use Modules\Challenges\Models\ChallengeCompletion;
use Modules\Gamification\Services\PointsService;

class DailyChallengeController extends Controller
{
    public function index()
    {
        $challenges = DailyChallenge::where('is_active', true)
            ->whereDate('available_from', '<=', now()->toDateString())
            ->where(fn ($q) => $q->whereNull('available_until')->orWhereDate('available_until', '>=', now()->toDateString()))
            ->with(['completions' => fn ($q) => $q->where('user_id', auth()->id())])
            ->orderByDesc('points_reward')->paginate(15);
        return view('challenges.index', compact('challenges'));
    }

    public function complete(DailyChallenge $challenge, PointsService $points)
    {
        abort_unless($challenge->is_active && $challenge->available_from->lte(today()) &&
            (!$challenge->available_until || $challenge->available_until->gte(today())), 404);

        DB::transaction(function () use ($challenge, $points) {
            $completion = ChallengeCompletion::firstOrCreate([
                'challenge_id' => $challenge->id,
                'user_id' => auth()->id(),
            ], ['completed_at' => now()]);

            if ($completion->wasRecentlyCreated) {
                $points->award(
                    auth()->user(),
                    (int) $challenge->points_reward,
                    'daily_challenge',
                    (string) $challenge->id,
                    'Completed challenge: ' . $challenge->title
                );
            }
        });

        return back()->with('success', 'Challenge completion recorded.');
    }
}
