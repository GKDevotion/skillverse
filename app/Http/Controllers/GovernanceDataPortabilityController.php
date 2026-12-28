<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDataPortability;
use Illuminate\Http\Request;

class GovernanceDataPortabilityController extends Controller
{
    public function index()
    {
        $records = GovernanceDataPortability::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-data-portability.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-data-portability.form', ['record' => new GovernanceDataPortability()]);
    }

    public function store(Request $request)
    {
        GovernanceDataPortability::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-data-portability.index')->with('success', 'Data portability request created successfully.');
    }

    public function edit(GovernanceDataPortability $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-data-portability.form', compact('record'));
    }

    public function update(Request $request, GovernanceDataPortability $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-data-portability.index')->with('success', 'Data portability request updated successfully.');
    }

    public function destroy(GovernanceDataPortability $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-data-portability.index')->with('success', 'Data portability request deleted successfully.');
    }

    private function authorizeOwner(GovernanceDataPortability $record): void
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
