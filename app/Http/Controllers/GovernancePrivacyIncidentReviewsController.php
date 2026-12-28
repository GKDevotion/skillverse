<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyIncidentReviews;
use Illuminate\Http\Request;

class GovernancePrivacyIncidentReviewsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyIncidentReviews::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-incident-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-incident-reviews.form', ['record' => new GovernancePrivacyIncidentReviews()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyIncidentReviews::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-incident-reviews.index')->with('success', 'Privacy incident review created successfully.');
    }

    public function edit(GovernancePrivacyIncidentReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-incident-reviews.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyIncidentReviews $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-incident-reviews.index')->with('success', 'Privacy incident review updated successfully.');
    }

    public function destroy(GovernancePrivacyIncidentReviews $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-incident-reviews.index')->with('success', 'Privacy incident review deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyIncidentReviews $record): void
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
