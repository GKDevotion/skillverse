<?php

namespace App\Modules\FocusZoneRetentionImprovementPlanReviews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionImprovementPlanReviewsController extends Controller
{
    private string $table = 'focus_zone_retention_improvement_plan_reviews';

    public function index()
    {
        $uid = auth()->id();
        $plans = DB::table('focus_zone_retention_improvement_action_plans')
            ->where('user_id', $uid)->orderBy('title')->get(['id', 'title']);

        $rows = DB::table($this->table . ' as r')
            ->join('focus_zone_retention_improvement_action_plans as p', function ($join) use ($uid) {
                $join->on('p.id', '=', 'r.action_plan_id')->where('p.user_id', '=', $uid);
            })
            ->where('r.user_id', $uid)
            ->orderByDesc('r.reviewed_on')
            ->select('r.*', 'p.title as plan_title')
            ->paginate(15);

        return view('focus-zone-retention-improvement-plan-reviews.index', compact('rows', 'plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_plan_id' => 'required|integer|min:1',
            'reviewed_on' => 'required|date',
            'effectiveness_score' => 'nullable|integer|min:1|max:100',
            'decision' => 'required|in:continue,adjust,escalate,complete',
            'findings' => 'nullable|string|max:5000',
            'recommendations' => 'nullable|string|max:5000',
        ]);

        abort_unless(
            DB::table('focus_zone_retention_improvement_action_plans')
                ->where('id', $data['action_plan_id'])
                ->where('user_id', auth()->id())->exists(),
            422,
            'The selected action plan is not available in your account.'
        );

        $data['user_id'] = auth()->id();
        DB::table($this->table)->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Action plan review saved.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Review deleted.');
    }
}
