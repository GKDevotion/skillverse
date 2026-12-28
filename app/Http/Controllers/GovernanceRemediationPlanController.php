<?php

namespace App\Http\Controllers;

use App\Models\GovernanceRemediationPlan;
use Illuminate\Http\Request;

class GovernanceRemediationPlanController extends Controller
{
    public function index()
    {
        $records = GovernanceRemediationPlan::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_remediation_plans.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_remediation_plans.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'finding_reference' => 'required|string|max:180',
            'plan_title' => 'required|string|max:180',
            'action_owner' => 'required|string|max:180',
            'target_date' => 'nullable|date',
            'progress_status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'plan_details' => 'nullable|string|max:5000',
        ]);
        GovernanceRemediationPlan::create(['user_id' => auth()->id(), 'finding_reference' => $validated['finding_reference'] ?? null, 'plan_title' => $validated['plan_title'] ?? null, 'action_owner' => $validated['action_owner'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'progress_status' => $validated['progress_status'] ?? null, 'plan_details' => $validated['plan_details'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_remediation_plans.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceRemediationPlan $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_remediation_plans.form', compact('record'));
    }

    public function update(Request $request, GovernanceRemediationPlan $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'finding_reference' => 'required|string|max:180',
            'plan_title' => 'required|string|max:180',
            'action_owner' => 'required|string|max:180',
            'target_date' => 'nullable|date',
            'progress_status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'plan_details' => 'nullable|string|max:5000',
        ]);
        $record->update(['finding_reference' => $validated['finding_reference'] ?? null, 'plan_title' => $validated['plan_title'] ?? null, 'action_owner' => $validated['action_owner'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'progress_status' => $validated['progress_status'] ?? null, 'plan_details' => $validated['plan_details'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_remediation_plans.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceRemediationPlan $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_remediation_plans.index')->with('success', 'Record deleted successfully.');
    }
}
