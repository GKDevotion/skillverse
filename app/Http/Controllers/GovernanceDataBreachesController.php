<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDataBreaches;
use Illuminate\Http\Request;

class GovernanceDataBreachesController extends Controller
{
    public function index()
    {
        $records = GovernanceDataBreaches::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-data-breaches.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-data-breaches.form', ['record' => new GovernanceDataBreaches()]);
    }

    public function store(Request $request)
    {
        GovernanceDataBreaches::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-data-breaches.index')->with('success', 'Data breach created successfully.');
    }

    public function edit(GovernanceDataBreaches $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-data-breaches.form', compact('record'));
    }

    public function update(Request $request, GovernanceDataBreaches $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-data-breaches.index')->with('success', 'Data breach updated successfully.');
    }

    public function destroy(GovernanceDataBreaches $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-data-breaches.index')->with('success', 'Data breach deleted successfully.');
    }

    private function authorizeOwner(GovernanceDataBreaches $record): void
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
