<?php

namespace App\Http\Controllers;

use App\Models\GovernanceRestrictionRequests;
use Illuminate\Http\Request;

class GovernanceRestrictionRequestsController extends Controller
{
    public function index()
    {
        $records = GovernanceRestrictionRequests::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-restriction-requests.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-restriction-requests.form', ['record' => new GovernanceRestrictionRequests()]);
    }

    public function store(Request $request)
    {
        GovernanceRestrictionRequests::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-restriction-requests.index')->with('success', 'Restriction request created successfully.');
    }

    public function edit(GovernanceRestrictionRequests $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-restriction-requests.form', compact('record'));
    }

    public function update(Request $request, GovernanceRestrictionRequests $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-restriction-requests.index')->with('success', 'Restriction request updated successfully.');
    }

    public function destroy(GovernanceRestrictionRequests $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-restriction-requests.index')->with('success', 'Restriction request deleted successfully.');
    }

    private function authorizeOwner(GovernanceRestrictionRequests $record): void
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
