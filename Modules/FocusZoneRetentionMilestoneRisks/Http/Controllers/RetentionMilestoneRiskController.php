<?php

namespace Modules\FocusZoneRetentionMilestoneRisks\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\FocusZoneRetentionMilestoneRisks\Models\RetentionMilestoneRisk;

class RetentionMilestoneRiskController extends Controller
{
    public function index(Request $request)
    {
        $risks = RetentionMilestoneRisk::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('focus-zone-retention-milestone-risks::index', compact('risks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'milestone_id' => ['required', 'integer', 'min:1'],
            'risk_title' => ['required', 'string', 'max:180'],
            'risk_details' => ['nullable', 'string', 'max:10000'],
            'severity' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'likelihood' => ['required', Rule::in(['low', 'medium', 'high'])],
            'status' => ['required', Rule::in(['open', 'mitigating', 'monitoring', 'resolved'])],
            'mitigation_plan' => ['nullable', 'string', 'max:10000'],
            'target_review_on' => ['nullable', 'date'],
        ]);

        $milestone = DB::table('focus_zone_retention_action_milestones')
            ->where('id', $data['milestone_id'])
            ->where('user_id', $request->user()->id)
            ->first();

        abort_unless($milestone, 404);

        $data['user_id'] = $request->user()->id;
        $data['resolved_at'] = $data['status'] === 'resolved' ? now() : null;
        RetentionMilestoneRisk::create($data);

        return back()->with('success', 'Milestone risk recorded.');
    }

    public function update(Request $request, int $risk)
    {
        $record = RetentionMilestoneRisk::where('user_id', $request->user()->id)->findOrFail($risk);
        $data = $request->validate([
            'risk_title' => ['required', 'string', 'max:180'],
            'risk_details' => ['nullable', 'string', 'max:10000'],
            'severity' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'likelihood' => ['required', Rule::in(['low', 'medium', 'high'])],
            'status' => ['required', Rule::in(['open', 'mitigating', 'monitoring', 'resolved'])],
            'mitigation_plan' => ['nullable', 'string', 'max:10000'],
            'target_review_on' => ['nullable', 'date'],
        ]);
        $data['resolved_at'] = $data['status'] === 'resolved' ? ($record->resolved_at ?? now()) : null;
        $record->update($data);

        return back()->with('success', 'Milestone risk updated.');
    }

    public function destroy(Request $request, int $risk)
    {
        RetentionMilestoneRisk::where('user_id', $request->user()->id)->findOrFail($risk)->delete();
        return back()->with('success', 'Milestone risk deleted.');
    }
}
