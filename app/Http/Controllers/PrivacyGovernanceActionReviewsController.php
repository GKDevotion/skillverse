<?php

namespace App\Http\Controllers;

use App\Models\PrivacyGovernanceActionReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyGovernanceActionReviewsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyGovernanceActionReviews::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-governance-action-reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-governance-action-reviews.form', ['record' => new PrivacyGovernanceActionReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyGovernanceActionReviews::create($data);
        return redirect()->route('privacy_governance_action_reviews.index')->with('success', 'Action review created successfully.');
    }

    public function edit(PrivacyGovernanceActionReviews $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-governance-action-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyGovernanceActionReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_governance_action_reviews.index')->with('success', 'Action review updated successfully.');
    }

    public function destroy(PrivacyGovernanceActionReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_governance_action_reviews.index')->with('success', 'Action review deleted successfully.');
    }

    private function authorizeOwner(PrivacyGovernanceActionReviews $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:Open,In Progress,Completed,On Hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
