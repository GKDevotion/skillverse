<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyRemediationPlans;
use Illuminate\Http\Request;

class GovernancePrivacyRemediationPlansController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyRemediationPlans::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-remediation-plans.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-remediation-plans.form', ['record' => new GovernancePrivacyRemediationPlans()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyRemediationPlans::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-remediation-plans.index')->with('success', 'Privacy remediation plan created successfully.');
    }

    public function edit(GovernancePrivacyRemediationPlans $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-remediation-plans.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyRemediationPlans $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-remediation-plans.index')->with('success', 'Privacy remediation plan updated successfully.');
    }

    public function destroy(GovernancePrivacyRemediationPlans $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-remediation-plans.index')->with('success', 'Privacy remediation plan deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyRemediationPlans $record): void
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
