<?php

namespace Modules\FocusZoneRetentionActionMilestones\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionActionMilestones\Models\RetentionActionMilestone;

class RetentionActionMilestoneController extends Controller
{
    private function ensureOwnedAction(int $userId, int $actionId): void
    {
        abort_unless(DB::table('focus_zone_retention_review_actions')
            ->where('id', $actionId)->where('user_id', $userId)->exists(), 404);
    }

    public function index(Request $request)
    {
        $userId = (int) $request->user()->id;
        $items = RetentionActionMilestone::where('user_id', $userId)->latest()->paginate(20);
        $actions = DB::table('focus_zone_retention_review_actions')
            ->where('user_id', $userId)->orderBy('action_title')->get();
        return view('focus-zone-retention-action-milestones::index', compact('items', 'actions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'action_id' => ['required', 'integer'],
            'milestone_title' => ['required', 'string', 'max:180'],
            'details' => ['nullable', 'string', 'max:5000'],
            'due_on' => ['nullable', 'date'],
        ]);
        $userId = (int) $request->user()->id;
        $this->ensureOwnedAction($userId, (int) $data['action_id']);
        RetentionActionMilestone::create($data + ['user_id' => $userId, 'status' => 'pending']);
        return back()->with('success', 'Milestone added.');
    }

    public function update(Request $request, RetentionActionMilestone $milestone)
    {
        abort_unless((int) $milestone->user_id === (int) $request->user()->id, 404);
        $data = $request->validate(['status' => ['required', 'in:pending,completed,cancelled']]);
        $milestone->status = $data['status'];
        $milestone->completed_at = $data['status'] === 'completed' ? now() : null;
        $milestone->save();
        return back()->with('success', 'Milestone updated.');
    }

    public function destroy(Request $request, RetentionActionMilestone $milestone)
    {
        abort_unless((int) $milestone->user_id === (int) $request->user()->id, 404);
        $milestone->delete();
        return back()->with('success', 'Milestone deleted.');
    }
}
