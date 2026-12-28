<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDataClassifications;
use Illuminate\Http\Request;

class GovernanceDataClassificationsController extends Controller
{
    public function index()
    {
        $records = GovernanceDataClassifications::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-data-classifications.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-data-classifications.form', ['record' => new GovernanceDataClassifications()]);
    }

    public function store(Request $request)
    {
        GovernanceDataClassifications::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-data-classifications.index')->with('success', 'Data classification created successfully.');
    }

    public function edit(GovernanceDataClassifications $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-data-classifications.form', compact('record'));
    }

    public function update(Request $request, GovernanceDataClassifications $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-data-classifications.index')->with('success', 'Data classification updated successfully.');
    }

    public function destroy(GovernanceDataClassifications $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-data-classifications.index')->with('success', 'Data classification deleted successfully.');
    }

    private function authorizeOwner(GovernanceDataClassifications $record): void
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
