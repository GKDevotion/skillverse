<?php

namespace App\Modules\FocusZoneRetentionImprovementProgressUpdates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FocusZoneRetentionImprovementProgressUpdatesController extends Controller
{
    private string $table = 'focus_zone_retention_improvement_progress_updates';

    public function index()
    {
        $uid = auth()->id();
        $plans = DB::table('focus_zone_retention_improvement_action_plans')
            ->where('user_id', $uid)->orderBy('title')->get(['id', 'title']);

        $rows = DB::table($this->table . ' as u')
            ->join('focus_zone_retention_improvement_action_plans as p', function ($join) use ($uid) {
                $join->on('p.id', '=', 'u.action_plan_id')->where('p.user_id', '=', $uid);
            })
            ->where('u.user_id', $uid)
            ->orderByDesc('u.update_date')
            ->select('u.*', 'p.title as plan_title')
            ->paginate(15);

        return view('focus-zone-retention-improvement-progress-updates.index', compact('rows', 'plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_plan_id' => 'required|integer|min:1',
            'update_date' => 'required|date',
            'progress_percent' => 'nullable|integer|min:0|max:100',
            'status' => 'required|in:in_progress,blocked,completed,on_hold',
            'update_summary' => 'required|string|max:5000',
            'blockers' => 'nullable|string|max:3000',
            'next_step' => 'nullable|string|max:3000',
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
        return back()->with('success', 'Progress update recorded.');
    }

    public function destroy(int $id)
    {
        DB::table($this->table)->where('id', $id)->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Progress update deleted.');
    }
}
