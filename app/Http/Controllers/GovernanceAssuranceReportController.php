<?php

namespace App\Http\Controllers;

use App\Models\GovernanceAssuranceReport;
use Illuminate\Http\Request;

class GovernanceAssuranceReportController extends Controller
{
    public function index()
    {
        $records = GovernanceAssuranceReport::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_assurance_reports.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_assurance_reports.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_title' => 'required|string|max:180',
            'reporting_period' => 'required|string|max:180',
            'prepared_by' => 'required|string|max:180',
            'issue_date' => 'nullable|date',
            'assurance_rating' => 'required|in:Low,Medium,High,Critical',
            'summary' => 'nullable|string|max:5000',
        ]);
        GovernanceAssuranceReport::create(['user_id' => auth()->id(), 'report_title' => $validated['report_title'] ?? null, 'reporting_period' => $validated['reporting_period'] ?? null, 'prepared_by' => $validated['prepared_by'] ?? null, 'issue_date' => $validated['issue_date'] ?? null, 'assurance_rating' => $validated['assurance_rating'] ?? null, 'summary' => $validated['summary'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_assurance_reports.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceAssuranceReport $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_assurance_reports.form', compact('record'));
    }

    public function update(Request $request, GovernanceAssuranceReport $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'report_title' => 'required|string|max:180',
            'reporting_period' => 'required|string|max:180',
            'prepared_by' => 'required|string|max:180',
            'issue_date' => 'nullable|date',
            'assurance_rating' => 'required|in:Low,Medium,High,Critical',
            'summary' => 'nullable|string|max:5000',
        ]);
        $record->update(['report_title' => $validated['report_title'] ?? null, 'reporting_period' => $validated['reporting_period'] ?? null, 'prepared_by' => $validated['prepared_by'] ?? null, 'issue_date' => $validated['issue_date'] ?? null, 'assurance_rating' => $validated['assurance_rating'] ?? null, 'summary' => $validated['summary'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_assurance_reports.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceAssuranceReport $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_assurance_reports.index')->with('success', 'Record deleted successfully.');
    }
}
