<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyRequests;
use Illuminate\Http\Request;

class GovernancePrivacyRequestsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyRequests::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-privacy-requests.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-requests.form', ['record' => new GovernancePrivacyRequests()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyRequests::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-privacy-requests.index')->with('success', 'Privacy request created successfully.');
    }

    public function edit(GovernancePrivacyRequests $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-privacy-requests.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyRequests $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-privacy-requests.index')->with('success', 'Privacy request updated successfully.');
    }

    public function destroy(GovernancePrivacyRequests $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-privacy-requests.index')->with('success', 'Privacy request deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyRequests $record): void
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
