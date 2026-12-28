<?php

namespace App\Http\Controllers;

use App\Models\GovernanceLegalHolds;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceLegalHoldsController extends Controller
{
    public function index()
    {
        $records = GovernanceLegalHolds::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-legal-holds.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-legal-holds.form', ['record' => new GovernanceLegalHolds()]);
    }

    public function store(Request $request)
    {
        GovernanceLegalHolds::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-legal-holds.index')->with('success', 'Legal hold created successfully.');
    }

    public function edit(GovernanceLegalHolds $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-legal-holds.form', compact('record'));
    }

    public function update(Request $request, GovernanceLegalHolds $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-legal-holds.index')->with('success', 'Legal hold updated successfully.');
    }

    public function destroy(GovernanceLegalHolds $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-legal-holds.index')->with('success', 'Legal hold deleted successfully.');
    }

    private function authorizeOwner(GovernanceLegalHolds $record): void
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
