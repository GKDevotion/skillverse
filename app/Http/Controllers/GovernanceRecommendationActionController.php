<?php

namespace App\Http\Controllers;
use App\Models\GovernanceRecommendationAction;
use Illuminate\Http\Request;
class GovernanceRecommendationActionController extends Controller {
    public function index() {
        $records = GovernanceRecommendationAction::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-recommendation-actions.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-recommendation-actions.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'recommendation_reference' => 'required|string|max:180',
            'action_title' => 'required|string|max:180',
            'action_owner' => 'required|string|max:180',
            'due_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'notes' => 'nullable|string|max:5000',
        ]);
        GovernanceRecommendationAction::create(['user_id' => auth()->id(), 'recommendation_reference' => $validated['recommendation_reference'] ?? null, 'action_title' => $validated['action_title'] ?? null, 'action_owner' => $validated['action_owner'] ?? null, 'due_date' => $validated['due_date'] ?? null, 'status' => $validated['status'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-recommendation-actions.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceRecommendationAction $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-recommendation-actions.form', compact('record'));
    }
    public function update(Request $request, GovernanceRecommendationAction $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'recommendation_reference' => 'required|string|max:180',
            'action_title' => 'required|string|max:180',
            'action_owner' => 'required|string|max:180',
            'due_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'notes' => 'nullable|string|max:5000',
        ]);
        $record->update(['recommendation_reference' => $validated['recommendation_reference'] ?? null, 'action_title' => $validated['action_title'] ?? null, 'action_owner' => $validated['action_owner'] ?? null, 'due_date' => $validated['due_date'] ?? null, 'status' => $validated['status'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-recommendation-actions.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceRecommendationAction $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-recommendation-actions.index')->with('success', 'Record deleted.');
    }
}
