<?php

namespace App\Http\Controllers;

use App\Models\GovernanceProcessingRegister;
use Illuminate\Http\Request;

class GovernanceProcessingRegisterController extends Controller
{
    public function index()
    {
        $records = GovernanceProcessingRegister::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-processing-register.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-processing-register.form', ['record' => new GovernanceProcessingRegister()]);
    }

    public function store(Request $request)
    {
        GovernanceProcessingRegister::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-processing-register.index')->with('success', 'Processing record created successfully.');
    }

    public function edit(GovernanceProcessingRegister $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-processing-register.form', compact('record'));
    }

    public function update(Request $request, GovernanceProcessingRegister $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-processing-register.index')->with('success', 'Processing record updated successfully.');
    }

    public function destroy(GovernanceProcessingRegister $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-processing-register.index')->with('success', 'Processing record deleted successfully.');
    }

    private function authorizeOwner(GovernanceProcessingRegister $record): void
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
