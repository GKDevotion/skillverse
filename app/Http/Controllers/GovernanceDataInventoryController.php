<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDataInventory;
use Illuminate\Http\Request;

class GovernanceDataInventoryController extends Controller
{
    public function index()
    {
        $records = GovernanceDataInventory::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-data-inventory.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-data-inventory.form', ['record' => new GovernanceDataInventory()]);
    }

    public function store(Request $request)
    {
        GovernanceDataInventory::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-data-inventory.index')->with('success', 'Data inventory created successfully.');
    }

    public function edit(GovernanceDataInventory $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-data-inventory.form', compact('record'));
    }

    public function update(Request $request, GovernanceDataInventory $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-data-inventory.index')->with('success', 'Data inventory updated successfully.');
    }

    public function destroy(GovernanceDataInventory $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-data-inventory.index')->with('success', 'Data inventory deleted successfully.');
    }

    private function authorizeOwner(GovernanceDataInventory $record): void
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
