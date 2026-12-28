<?php

namespace App\Http\Controllers;

use App\Models\GovernanceRiskAssessment;
use Illuminate\Http\Request;

class GovernanceRiskAssessmentController extends Controller
{
    public function index()
    {
        $records = GovernanceRiskAssessment::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_risk_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_risk_assessments.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'risk_reference' => 'required|string|max:180',
            'risk_title' => 'required|string|max:180',
            'likelihood' => 'required|in:Very Low,Low,Medium,High,Very High',
            'impact' => 'required|in:Very Low,Low,Medium,High,Very High',
            'mitigation' => 'nullable|string|max:5000',
            'review_date' => 'nullable|date',
        ]);
        GovernanceRiskAssessment::create(['user_id' => auth()->id(), 'risk_reference' => $validated['risk_reference'] ?? null, 'risk_title' => $validated['risk_title'] ?? null, 'likelihood' => $validated['likelihood'] ?? null, 'impact' => $validated['impact'] ?? null, 'mitigation' => $validated['mitigation'] ?? null, 'review_date' => $validated['review_date'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_risk_assessments.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceRiskAssessment $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_risk_assessments.form', compact('record'));
    }

    public function update(Request $request, GovernanceRiskAssessment $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'risk_reference' => 'required|string|max:180',
            'risk_title' => 'required|string|max:180',
            'likelihood' => 'required|in:Very Low,Low,Medium,High,Very High',
            'impact' => 'required|in:Very Low,Low,Medium,High,Very High',
            'mitigation' => 'nullable|string|max:5000',
            'review_date' => 'nullable|date',
        ]);
        $record->update(['risk_reference' => $validated['risk_reference'] ?? null, 'risk_title' => $validated['risk_title'] ?? null, 'likelihood' => $validated['likelihood'] ?? null, 'impact' => $validated['impact'] ?? null, 'mitigation' => $validated['mitigation'] ?? null, 'review_date' => $validated['review_date'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_risk_assessments.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceRiskAssessment $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_risk_assessments.index')->with('success', 'Record deleted successfully.');
    }
}
