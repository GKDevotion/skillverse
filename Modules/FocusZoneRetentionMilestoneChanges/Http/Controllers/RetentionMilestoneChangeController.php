<?php

namespace Modules\FocusZoneRetentionMilestoneChanges\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FocusZoneRetentionMilestoneChanges\Models\RetentionMilestoneChange;

class RetentionMilestoneChangeController extends Controller
{
    public function index(Request $request)
    {
        $changes = RetentionMilestoneChange::where('user_id', $request->user()->id)
            ->latest('changed_at')->paginate(20);

        return view('focus-zone-retention-milestone-changes::index', compact('changes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'field_name' => ['required', 'string', 'max:100'],
            'old_value' => ['nullable', 'string', 'max:10000'],
            'new_value' => ['nullable', 'string', 'max:10000'],
            'change_reason' => ['nullable', 'string', 'max:5000'],
            'changed_at' => ['nullable', 'date'],
        ]);

        $milestone = DB::table('focus_zone_retention_action_milestones')
            ->where('id', $data['milestone_id'])
            ->where('user_id', $request->user()->id)
            ->first();

        abort_unless($milestone, 404);

        $data['user_id'] = $request->user()->id;
        $data['changed_at'] = $data['changed_at'] ?? now();
        RetentionMilestoneChange::create($data);

        return back()->with('success', 'Milestone change recorded.');
    }

    public function destroy(Request $request, int $change)
    {
        RetentionMilestoneChange::where('user_id', $request->user()->id)->findOrFail($change)->delete();
        return back()->with('success', 'Change record deleted.');
    }
}
