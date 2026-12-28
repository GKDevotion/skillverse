<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDataSharing;
use Illuminate\Http\Request;

class GovernanceDataSharingController extends Controller
{
    public function index()
    {
        $records = GovernanceDataSharing::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-data-sharing.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-data-sharing.form', ['record' => new GovernanceDataSharing()]);
    }

    public function store(Request $request)
    {
        GovernanceDataSharing::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-data-sharing.index')->with('success', 'Data sharing record created successfully.');
    }

    public function edit(GovernanceDataSharing $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-data-sharing.form', compact('record'));
    }

    public function update(Request $request, GovernanceDataSharing $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-data-sharing.index')->with('success', 'Data sharing record updated successfully.');
    }

    public function destroy(GovernanceDataSharing $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-data-sharing.index')->with('success', 'Data sharing record deleted successfully.');
    }

    private function authorizeOwner(GovernanceDataSharing $record): void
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
