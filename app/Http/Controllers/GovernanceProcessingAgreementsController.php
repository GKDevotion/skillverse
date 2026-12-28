<?php

namespace App\Http\Controllers;

use App\Models\GovernanceProcessingAgreements;
use Illuminate\Http\Request;

class GovernanceProcessingAgreementsController extends Controller
{
    public function index()
    {
        $records = GovernanceProcessingAgreements::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-processing-agreements.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-processing-agreements.form', ['record' => new GovernanceProcessingAgreements()]);
    }

    public function store(Request $request)
    {
        GovernanceProcessingAgreements::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-processing-agreements.index')->with('success', 'Processing agreement created successfully.');
    }

    public function edit(GovernanceProcessingAgreements $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-processing-agreements.form', compact('record'));
    }

    public function update(Request $request, GovernanceProcessingAgreements $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-processing-agreements.index')->with('success', 'Processing agreement updated successfully.');
    }

    public function destroy(GovernanceProcessingAgreements $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-processing-agreements.index')->with('success', 'Processing agreement deleted successfully.');
    }

    private function authorizeOwner(GovernanceProcessingAgreements $record): void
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
