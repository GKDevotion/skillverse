<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDisclosureLogs;
use Illuminate\Http\Request;

class GovernanceDisclosureLogsController extends Controller
{
    public function index()
    {
        $records = GovernanceDisclosureLogs::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-disclosure-logs.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-disclosure-logs.form', ['record' => new GovernanceDisclosureLogs()]);
    }

    public function store(Request $request)
    {
        GovernanceDisclosureLogs::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-disclosure-logs.index')->with('success', 'Disclosure log created successfully.');
    }

    public function edit(GovernanceDisclosureLogs $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-disclosure-logs.form', compact('record'));
    }

    public function update(Request $request, GovernanceDisclosureLogs $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-disclosure-logs.index')->with('success', 'Disclosure log updated successfully.');
    }

    public function destroy(GovernanceDisclosureLogs $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-disclosure-logs.index')->with('success', 'Disclosure log deleted successfully.');
    }

    private function authorizeOwner(GovernanceDisclosureLogs $record): void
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
