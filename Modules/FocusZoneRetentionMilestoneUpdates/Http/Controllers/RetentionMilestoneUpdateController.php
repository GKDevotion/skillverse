<?php

namespace Modules\FocusZoneRetentionMilestoneUpdates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionMilestoneUpdates\Models\RetentionMilestoneUpdate;

class RetentionMilestoneUpdateController extends Controller
{
    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;
        $milestones = DB::table('focus_zone_retention_action_milestones as m')
            ->join('focus_zone_retention_review_actions as a', function ($join) {
                $join->on('a.id', '=', 'm.action_id')->on('a.user_id', '=', 'm.user_id');
            })
            ->where('m.user_id', $userId)
            ->select('m.id', 'm.milestone_title', 'a.action_title')
            ->orderBy('a.action_title')->get();
        $updates = RetentionMilestoneUpdate::where('user_id', $userId)->latest()->paginate(25);
        return view('focus-zone-retention-milestone-updates::index', compact('milestones', 'updates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer'],
            'update_type' => ['required', 'in:progress,blocker,decision,completion_note'],
            'update_note' => ['required', 'string', 'max:5000'],
        ]);
        $userId = (int) $request->user()->id;
        $owned = DB::table('focus_zone_retention_action_milestones')
            ->where('id', $data['milestone_id'])->where('user_id', $userId)->exists();
        abort_unless($owned, 404);
        RetentionMilestoneUpdate::create([
            'user_id' => $userId,
            'milestone_id' => $data['milestone_id'],
            'update_type' => $data['update_type'],
            'update_note' => $data['update_note'],
        ]);
        return back()->with('success', 'Milestone update recorded.');
    }

    public function destroy(Request $request, RetentionMilestoneUpdate $update)
    {
        abort_unless((int) $update->user_id === (int) $request->user()->id, 404);
        $update->delete();
        return back()->with('success', 'Update deleted.');
    }
}
