<?php

namespace App\Http\Controllers;

use App\Models\GovernanceIssueEscalation;
use Illuminate\Http\Request;

class GovernanceIssueEscalationController extends Controller
{
    public function index()
    {
        $records = GovernanceIssueEscalation::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_issue_escalations.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_issue_escalations.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'issue_reference' => 'required|string|max:180',
            'issue_summary' => 'nullable|string|max:5000',
            'escalation_level' => 'required|in:Low,Medium,High,Critical',
            'escalated_to' => 'required|string|max:180',
            'escalation_date' => 'nullable|date',
            'resolution_status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceIssueEscalation::create(['user_id' => auth()->id(), 'issue_reference' => $validated['issue_reference'] ?? null, 'issue_summary' => $validated['issue_summary'] ?? null, 'escalation_level' => $validated['escalation_level'] ?? null, 'escalated_to' => $validated['escalated_to'] ?? null, 'escalation_date' => $validated['escalation_date'] ?? null, 'resolution_status' => $validated['resolution_status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_issue_escalations.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceIssueEscalation $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_issue_escalations.form', compact('record'));
    }

    public function update(Request $request, GovernanceIssueEscalation $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'issue_reference' => 'required|string|max:180',
            'issue_summary' => 'nullable|string|max:5000',
            'escalation_level' => 'required|in:Low,Medium,High,Critical',
            'escalated_to' => 'required|string|max:180',
            'escalation_date' => 'nullable|date',
            'resolution_status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['issue_reference' => $validated['issue_reference'] ?? null, 'issue_summary' => $validated['issue_summary'] ?? null, 'escalation_level' => $validated['escalation_level'] ?? null, 'escalated_to' => $validated['escalated_to'] ?? null, 'escalation_date' => $validated['escalation_date'] ?? null, 'resolution_status' => $validated['resolution_status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_issue_escalations.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceIssueEscalation $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_issue_escalations.index')->with('success', 'Record deleted successfully.');
    }
}
