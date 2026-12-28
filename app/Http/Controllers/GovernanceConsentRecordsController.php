<?php

namespace App\Http\Controllers;

use App\Models\GovernanceConsentRecords;
use Illuminate\Http\Request;

class GovernanceConsentRecordsController extends Controller
{
    public function index()
    {
        $records = GovernanceConsentRecords::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-consent-records.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-consent-records.form', ['record' => new GovernanceConsentRecords()]);
    }

    public function store(Request $request)
    {
        GovernanceConsentRecords::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-consent-records.index')->with('success', 'Consent record created successfully.');
    }

    public function edit(GovernanceConsentRecords $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-consent-records.form', compact('record'));
    }

    public function update(Request $request, GovernanceConsentRecords $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-consent-records.index')->with('success', 'Consent record updated successfully.');
    }

    public function destroy(GovernanceConsentRecords $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-consent-records.index')->with('success', 'Consent record deleted successfully.');
    }

    private function authorizeOwner(GovernanceConsentRecords $record): void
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
