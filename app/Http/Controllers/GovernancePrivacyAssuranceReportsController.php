<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyAssuranceReports;
use Illuminate\Http\Request;

class GovernancePrivacyAssuranceReportsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyAssuranceReports::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-assurance-reports.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-assurance-reports.form', ['record' => new GovernancePrivacyAssuranceReports()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyAssuranceReports::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-assurance-reports.index')->with('success', 'Privacy assurance report created successfully.');
    }

    public function edit(GovernancePrivacyAssuranceReports $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-assurance-reports.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyAssuranceReports $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-assurance-reports.index')->with('success', 'Privacy assurance report updated successfully.');
    }

    public function destroy(GovernancePrivacyAssuranceReports $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-assurance-reports.index')->with('success', 'Privacy assurance report deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyAssuranceReports $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_review,approved,rejected,closed'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:5000'],
            'resolution' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
