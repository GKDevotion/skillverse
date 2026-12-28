<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyReviewSchedules;
use Illuminate\Http\Request;

class GovernancePrivacyReviewSchedulesController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyReviewSchedules::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-review-schedules.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-review-schedules.form', ['record' => new GovernancePrivacyReviewSchedules()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyReviewSchedules::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-review-schedules.index')->with('success', 'Privacy review schedule created successfully.');
    }

    public function edit(GovernancePrivacyReviewSchedules $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-review-schedules.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyReviewSchedules $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-review-schedules.index')->with('success', 'Privacy review schedule updated successfully.');
    }

    public function destroy(GovernancePrivacyReviewSchedules $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-review-schedules.index')->with('success', 'Privacy review schedule deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyReviewSchedules $record): void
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
