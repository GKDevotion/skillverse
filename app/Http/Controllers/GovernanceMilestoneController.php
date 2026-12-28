<?php

namespace App\Http\Controllers;
use App\Models\GovernanceMilestone;
use Illuminate\Http\Request;
class GovernanceMilestoneController extends Controller {
    public function index() {
        $records = GovernanceMilestone::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-milestones.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-milestones.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'milestone_name' => 'required|string|max:180',
            'description' => 'nullable|string|max:5000',
            'target_date' => 'nullable|date',
            'completed_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceMilestone::create(['user_id' => auth()->id(), 'milestone_name' => $validated['milestone_name'] ?? null, 'description' => $validated['description'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'completed_date' => $validated['completed_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-milestones.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceMilestone $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-milestones.form', compact('record'));
    }
    public function update(Request $request, GovernanceMilestone $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'milestone_name' => 'required|string|max:180',
            'description' => 'nullable|string|max:5000',
            'target_date' => 'nullable|date',
            'completed_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['milestone_name' => $validated['milestone_name'] ?? null, 'description' => $validated['description'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'completed_date' => $validated['completed_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-milestones.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceMilestone $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-milestones.index')->with('success', 'Record deleted.');
    }
}
