<?php

namespace App\Http\Controllers;

use App\Models\GovernanceIncident;
use Illuminate\Http\Request;

class GovernanceIncidentController extends Controller
{
    public function index()
    {
        $records = GovernanceIncident::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_incidents.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_incidents.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'incident_reference' => 'required|string|max:180',
            'incident_title' => 'required|string|max:180',
            'incident_date' => 'nullable|date',
            'severity' => 'required|in:Low,Medium,High,Critical',
            'description' => 'nullable|string|max:5000',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceIncident::create(['user_id' => auth()->id(), 'incident_reference' => $validated['incident_reference'] ?? null, 'incident_title' => $validated['incident_title'] ?? null, 'incident_date' => $validated['incident_date'] ?? null, 'severity' => $validated['severity'] ?? null, 'description' => $validated['description'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_incidents.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceIncident $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_incidents.form', compact('record'));
    }

    public function update(Request $request, GovernanceIncident $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'incident_reference' => 'required|string|max:180',
            'incident_title' => 'required|string|max:180',
            'incident_date' => 'nullable|date',
            'severity' => 'required|in:Low,Medium,High,Critical',
            'description' => 'nullable|string|max:5000',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['incident_reference' => $validated['incident_reference'] ?? null, 'incident_title' => $validated['incident_title'] ?? null, 'incident_date' => $validated['incident_date'] ?? null, 'severity' => $validated['severity'] ?? null, 'description' => $validated['description'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_incidents.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceIncident $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_incidents.index')->with('success', 'Record deleted successfully.');
    }
}
