<?php

namespace App\Http\Controllers;
use App\Models\GovernanceTrainingRecord;
use Illuminate\Http\Request;
class GovernanceTrainingRecordController extends Controller {
    public function index() {
        $records = GovernanceTrainingRecord::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-training-records.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-training-records.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'training_title' => 'required|string|max:180',
            'participant_name' => 'required|string|max:180',
            'completion_date' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);
        GovernanceTrainingRecord::create(['user_id' => auth()->id(), 'training_title' => $validated['training_title'] ?? null, 'participant_name' => $validated['participant_name'] ?? null, 'completion_date' => $validated['completion_date'] ?? null, 'valid_until' => $validated['valid_until'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-training-records.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceTrainingRecord $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-training-records.form', compact('record'));
    }
    public function update(Request $request, GovernanceTrainingRecord $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'training_title' => 'required|string|max:180',
            'participant_name' => 'required|string|max:180',
            'completion_date' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);
        $record->update(['training_title' => $validated['training_title'] ?? null, 'participant_name' => $validated['participant_name'] ?? null, 'completion_date' => $validated['completion_date'] ?? null, 'valid_until' => $validated['valid_until'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-training-records.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceTrainingRecord $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-training-records.index')->with('success', 'Record deleted.');
    }
}
