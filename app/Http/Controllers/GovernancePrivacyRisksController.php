<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyRisks;
use Illuminate\Http\Request;

class GovernancePrivacyRisksController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyRisks::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-risks.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-risks.form', ['record' => new GovernancePrivacyRisks()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyRisks::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-risks.index')->with('success', 'Privacy risk created successfully.');
    }

    public function edit(GovernancePrivacyRisks $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-risks.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyRisks $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-risks.index')->with('success', 'Privacy risk updated successfully.');
    }

    public function destroy(GovernancePrivacyRisks $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-risks.index')->with('success', 'Privacy risk deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyRisks $record): void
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
