<?php

namespace App\Http\Controllers;
use App\Models\GovernanceEvidenceReview;
use Illuminate\Http\Request;
class GovernanceEvidenceReviewController extends Controller {
    public function index() {
        $records = GovernanceEvidenceReview::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-evidence-reviews.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-evidence-reviews.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'evidence_reference' => 'required|string|max:180',
            'reviewer_name' => 'required|string|max:180',
            'review_outcome' => 'required|in:Accepted,Needs revision,Rejected,Not applicable',
            'review_date' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);
        GovernanceEvidenceReview::create(['user_id' => auth()->id(), 'evidence_reference' => $validated['evidence_reference'] ?? null, 'reviewer_name' => $validated['reviewer_name'] ?? null, 'review_outcome' => $validated['review_outcome'] ?? null, 'review_date' => $validated['review_date'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-evidence-reviews.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceEvidenceReview $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-evidence-reviews.form', compact('record'));
    }
    public function update(Request $request, GovernanceEvidenceReview $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'evidence_reference' => 'required|string|max:180',
            'reviewer_name' => 'required|string|max:180',
            'review_outcome' => 'required|in:Accepted,Needs revision,Rejected,Not applicable',
            'review_date' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);
        $record->update(['evidence_reference' => $validated['evidence_reference'] ?? null, 'reviewer_name' => $validated['reviewer_name'] ?? null, 'review_outcome' => $validated['review_outcome'] ?? null, 'review_date' => $validated['review_date'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-evidence-reviews.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceEvidenceReview $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-evidence-reviews.index')->with('success', 'Record deleted.');
    }
}
