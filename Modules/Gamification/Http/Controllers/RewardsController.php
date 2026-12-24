<?php

namespace Modules\Gamification\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Gamification\Models\PointTransaction;
use Modules\Gamification\Models\Badge;

class RewardsController extends Controller
{
    public function leaderboard()
    {
        $leaders = PointTransaction::select('user_id', DB::raw('SUM(points) as points_total'))
            ->groupBy('user_id')->orderByDesc('points_total')->limit(50)
            ->with('user:id,name')->get();
        return view('gamification.leaderboard', compact('leaders'));
    }

    public function mine()
    {
        $transactions = PointTransaction::where('user_id', auth()->id())->latest()->paginate(20);
        $total = (int) PointTransaction::where('user_id', auth()->id())->sum('points');
        $badges = auth()->user()->badges()->where('is_active', true)->get();
        return view('gamification.mine', compact('transactions','total','badges'));
    }
}
