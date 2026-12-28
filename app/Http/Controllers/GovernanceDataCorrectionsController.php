<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDataCorrections;
use Illuminate\Http\Request;

class GovernanceDataCorrectionsController extends Controller
{
    public function index()
    {
        $records = GovernanceDataCorrections::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-data-corrections.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-data-corrections.form', ['record' => new GovernanceDataCorrections()]);
    }

    public function store(Request $request)
    {
        GovernanceDataCorrections::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-data-corrections.index')->with('success', 'Data correction request created successfully.');
    }

    public function edit(GovernanceDataCorrections $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-data-corrections.form', compact('record'));
    }

    public function update(Request $request, GovernanceDataCorrections $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-data-corrections.index')->with('success', 'Data correction request updated successfully.');
    }

    public function destroy(GovernanceDataCorrections $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-data-corrections.index')->with('success', 'Data correction request deleted successfully.');
    }

    private function authorizeOwner(GovernanceDataCorrections $record): void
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
