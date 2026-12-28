<?php

namespace App\Http\Controllers;

use App\Models\GovernanceAuditFinding;
use Illuminate\Http\Request;

class GovernanceAuditFindingController extends Controller
{
    public function index()
    {
        $records = GovernanceAuditFinding::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_audit_findings.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_audit_findings.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'audit_reference' => 'required|string|max:180',
            'finding_title' => 'required|string|max:180',
            'finding_detail' => 'nullable|string|max:5000',
            'severity' => 'required|in:Low,Medium,High,Critical',
            'recommendation' => 'nullable|string|max:5000',
            'target_date' => 'nullable|date',
        ]);
        GovernanceAuditFinding::create(['user_id' => auth()->id(), 'audit_reference' => $validated['audit_reference'] ?? null, 'finding_title' => $validated['finding_title'] ?? null, 'finding_detail' => $validated['finding_detail'] ?? null, 'severity' => $validated['severity'] ?? null, 'recommendation' => $validated['recommendation'] ?? null, 'target_date' => $validated['target_date'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_audit_findings.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceAuditFinding $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_audit_findings.form', compact('record'));
    }

    public function update(Request $request, GovernanceAuditFinding $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'audit_reference' => 'required|string|max:180',
            'finding_title' => 'required|string|max:180',
            'finding_detail' => 'nullable|string|max:5000',
            'severity' => 'required|in:Low,Medium,High,Critical',
            'recommendation' => 'nullable|string|max:5000',
            'target_date' => 'nullable|date',
        ]);
        $record->update(['audit_reference' => $validated['audit_reference'] ?? null, 'finding_title' => $validated['finding_title'] ?? null, 'finding_detail' => $validated['finding_detail'] ?? null, 'severity' => $validated['severity'] ?? null, 'recommendation' => $validated['recommendation'] ?? null, 'target_date' => $validated['target_date'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_audit_findings.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceAuditFinding $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_audit_findings.index')->with('success', 'Record deleted successfully.');
    }
}
