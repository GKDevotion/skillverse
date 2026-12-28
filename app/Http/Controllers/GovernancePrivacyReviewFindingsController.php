<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyReviewFindings;
use Illuminate\Http\Request;

class GovernancePrivacyReviewFindingsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyReviewFindings::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-review-findings.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-review-findings.form', ['record' => new GovernancePrivacyReviewFindings()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyReviewFindings::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-review-findings.index')->with('success', 'Privacy review finding created successfully.');
    }

    public function edit(GovernancePrivacyReviewFindings $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-review-findings.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyReviewFindings $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-review-findings.index')->with('success', 'Privacy review finding updated successfully.');
    }

    public function destroy(GovernancePrivacyReviewFindings $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-review-findings.index')->with('success', 'Privacy review finding deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyReviewFindings $record): void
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
