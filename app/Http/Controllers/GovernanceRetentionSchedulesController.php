<?php

namespace App\Http\Controllers;

use App\Models\GovernanceRetentionSchedules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceRetentionSchedulesController extends Controller
{
    public function index()
    {
        $records = GovernanceRetentionSchedules::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-retention-schedules.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-retention-schedules.form', ['record' => new GovernanceRetentionSchedules()]);
    }

    public function store(Request $request)
    {
        GovernanceRetentionSchedules::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-retention-schedules.index')->with('success', 'Retention schedule created successfully.');
    }

    public function edit(GovernanceRetentionSchedules $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-retention-schedules.form', compact('record'));
    }

    public function update(Request $request, GovernanceRetentionSchedules $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-retention-schedules.index')->with('success', 'Retention schedule updated successfully.');
    }

    public function destroy(GovernanceRetentionSchedules $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-retention-schedules.index')->with('success', 'Retention schedule deleted successfully.');
    }

    private function authorizeOwner(GovernanceRetentionSchedules $record): void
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
