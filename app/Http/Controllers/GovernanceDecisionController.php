<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDecision;
use Illuminate\Http\Request;

class GovernanceDecisionController extends Controller
{
    public function index()
    {
        $records = GovernanceDecision::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_decisions_register.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_decisions_register.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'decision_reference' => 'required|string|max:180',
            'decision_title' => 'required|string|max:180',
            'decision_date' => 'nullable|date',
            'decision_owner' => 'required|string|max:180',
            'decision_detail' => 'nullable|string|max:5000',
            'implementation_status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceDecision::create(['user_id' => auth()->id(), 'decision_reference' => $validated['decision_reference'] ?? null, 'decision_title' => $validated['decision_title'] ?? null, 'decision_date' => $validated['decision_date'] ?? null, 'decision_owner' => $validated['decision_owner'] ?? null, 'decision_detail' => $validated['decision_detail'] ?? null, 'implementation_status' => $validated['implementation_status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_decisions_register.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceDecision $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_decisions_register.form', compact('record'));
    }

    public function update(Request $request, GovernanceDecision $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'decision_reference' => 'required|string|max:180',
            'decision_title' => 'required|string|max:180',
            'decision_date' => 'nullable|date',
            'decision_owner' => 'required|string|max:180',
            'decision_detail' => 'nullable|string|max:5000',
            'implementation_status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['decision_reference' => $validated['decision_reference'] ?? null, 'decision_title' => $validated['decision_title'] ?? null, 'decision_date' => $validated['decision_date'] ?? null, 'decision_owner' => $validated['decision_owner'] ?? null, 'decision_detail' => $validated['decision_detail'] ?? null, 'implementation_status' => $validated['implementation_status'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_decisions_register.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceDecision $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_decisions_register.index')->with('success', 'Record deleted successfully.');
    }
}
