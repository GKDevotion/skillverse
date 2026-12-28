<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyApprovals;
use Illuminate\Http\Request;

class GovernancePrivacyApprovalsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyApprovals::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-approvals.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-approvals.form', ['record' => new GovernancePrivacyApprovals()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyApprovals::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-approvals.index')->with('success', 'Privacy approval created successfully.');
    }

    public function edit(GovernancePrivacyApprovals $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-approvals.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyApprovals $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-approvals.index')->with('success', 'Privacy approval updated successfully.');
    }

    public function destroy(GovernancePrivacyApprovals $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-approvals.index')->with('success', 'Privacy approval deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyApprovals $record): void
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
