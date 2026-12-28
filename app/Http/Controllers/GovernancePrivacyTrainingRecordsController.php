<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyTrainingRecords;
use Illuminate\Http\Request;

class GovernancePrivacyTrainingRecordsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyTrainingRecords::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-training-records.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-training-records.form', ['record' => new GovernancePrivacyTrainingRecords()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyTrainingRecords::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-training-records.index')->with('success', 'Privacy training record created successfully.');
    }

    public function edit(GovernancePrivacyTrainingRecords $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-training-records.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyTrainingRecords $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-training-records.index')->with('success', 'Privacy training record updated successfully.');
    }

    public function destroy(GovernancePrivacyTrainingRecords $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-training-records.index')->with('success', 'Privacy training record deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyTrainingRecords $record): void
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
