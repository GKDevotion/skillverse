<?php

namespace Modules\FocusZoneRetentionMilestoneDecisions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\FocusZoneRetentionMilestoneDecisions\Models\RetentionMilestoneDecision;

class RetentionMilestoneDecisionController extends Controller
{
    public function index(Request $request)
    {
        $decisions = RetentionMilestoneDecision::where('user_id', $request->user()->id)
            ->latest('decided_on')->paginate(20);

        return view('focus-zone-retention-milestone-decisions::index', compact('decisions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'decision_title' => ['required', 'string', 'max:180'],
            'decision_type' => ['required', Rule::in(['scope', 'schedule', 'priority', 'resource', 'other'])],
            'decision_details' => ['nullable', 'string', 'max:10000'],
            'rationale' => ['nullable', 'string', 'max:10000'],
            'decided_on' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'superseded', 'withdrawn'])],
        ]);

        $milestone = DB::table('focus_zone_retention_action_milestones')
            ->where('id', $data['milestone_id'])
            ->where('user_id', $request->user()->id)->first();
        abort_unless($milestone, 404);

        $data['user_id'] = $request->user()->id;
        RetentionMilestoneDecision::create($data);

        return back()->with('success', 'Milestone decision recorded.');
    }

    public function update(Request $request, int $decision)
    {
        $record = RetentionMilestoneDecision::where('user_id', $request->user()->id)->findOrFail($decision);
        $data = $request->validate([
            'decision_title' => ['required', 'string', 'max:180'],
            'decision_type' => ['required', Rule::in(['scope', 'schedule', 'priority', 'resource', 'other'])],
            'decision_details' => ['nullable', 'string', 'max:10000'],
            'rationale' => ['nullable', 'string', 'max:10000'],
            'decided_on' => ['required', 'date'],
            'status' => ['required', Rule::in(['active', 'superseded', 'withdrawn'])],
        ]);
        $record->update($data);

        return back()->with('success', 'Decision updated.');
    }

    public function destroy(Request $request, int $decision)
    {
        RetentionMilestoneDecision::where('user_id', $request->user()->id)->findOrFail($decision)->delete();
        return back()->with('success', 'Decision deleted.');
    }
}
