<?php

namespace App\Http\Controllers;

use App\Models\PrivacyGovernanceDecisions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyGovernanceDecisionsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyGovernanceDecisions::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-governance-decisions.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-governance-decisions.form', ['record' => new PrivacyGovernanceDecisions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyGovernanceDecisions::create($data);

        return redirect()->route('privacy_governance_decisions.index')->with('success', 'Governance decision created successfully.');
    }

    public function edit(PrivacyGovernanceDecisions $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-governance-decisions.form', compact('record'));
    }

    public function update(Request $request, PrivacyGovernanceDecisions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_governance_decisions.index')->with('success', 'Governance decision updated successfully.');
    }

    public function destroy(PrivacyGovernanceDecisions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_governance_decisions.index')->with('success', 'Governance decision deleted successfully.');
    }

    private function authorizeOwner(PrivacyGovernanceDecisions $record): void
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
