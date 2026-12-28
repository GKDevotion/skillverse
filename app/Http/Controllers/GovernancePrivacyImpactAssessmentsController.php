<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyImpactAssessments;
use Illuminate\Http\Request;

class GovernancePrivacyImpactAssessmentsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyImpactAssessments::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-impact-assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-impact-assessments.form', ['record' => new GovernancePrivacyImpactAssessments()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyImpactAssessments::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-impact-assessments.index')->with('success', 'Privacy impact assessment created successfully.');
    }

    public function edit(GovernancePrivacyImpactAssessments $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-impact-assessments.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyImpactAssessments $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-impact-assessments.index')->with('success', 'Privacy impact assessment updated successfully.');
    }

    public function destroy(GovernancePrivacyImpactAssessments $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-impact-assessments.index')->with('success', 'Privacy impact assessment deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyImpactAssessments $record): void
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
