<?php

namespace App\Http\Controllers;

use App\Models\GovernanceAuditSchedule;
use Illuminate\Http\Request;

class GovernanceAuditScheduleController extends Controller
{
    public function index()
    {
        $records = GovernanceAuditSchedule::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_audit_schedules.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_audit_schedules.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'audit_title' => 'required|string|max:180',
            'audit_scope' => 'nullable|string|max:5000',
            'planned_start' => 'nullable|date',
            'planned_end' => 'nullable|date',
            'lead_auditor' => 'required|string|max:180',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceAuditSchedule::create(['user_id' => auth()->id(), 'audit_title' => $validated['audit_title'] ?? null, 'audit_scope' => $validated['audit_scope'] ?? null, 'planned_start' => $validated['planned_start'] ?? null, 'planned_end' => $validated['planned_end'] ?? null, 'lead_auditor' => $validated['lead_auditor'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_audit_schedules.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceAuditSchedule $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_audit_schedules.form', compact('record'));
    }

    public function update(Request $request, GovernanceAuditSchedule $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'audit_title' => 'required|string|max:180',
            'audit_scope' => 'nullable|string|max:5000',
            'planned_start' => 'nullable|date',
            'planned_end' => 'nullable|date',
            'lead_auditor' => 'required|string|max:180',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['audit_title' => $validated['audit_title'] ?? null, 'audit_scope' => $validated['audit_scope'] ?? null, 'planned_start' => $validated['planned_start'] ?? null, 'planned_end' => $validated['planned_end'] ?? null, 'lead_auditor' => $validated['lead_auditor'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_audit_schedules.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceAuditSchedule $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_audit_schedules.index')->with('success', 'Record deleted successfully.');
    }
}
