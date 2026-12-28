<?php

namespace App\Http\Controllers;
use App\Models\GovernancePolicyReview;
use Illuminate\Http\Request;
class GovernancePolicyReviewController extends Controller {
    public function index() {
        $records = GovernancePolicyReview::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-policy-reviews.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-policy-reviews.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'policy_name' => 'required|string|max:180',
            'version_reference' => 'required|string|max:180',
            'review_date' => 'nullable|date',
            'next_review_date' => 'nullable|date',
            'review_status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'comments' => 'nullable|string|max:5000',
        ]);
        GovernancePolicyReview::create(['user_id' => auth()->id(), 'policy_name' => $validated['policy_name'] ?? null, 'version_reference' => $validated['version_reference'] ?? null, 'review_date' => $validated['review_date'] ?? null, 'next_review_date' => $validated['next_review_date'] ?? null, 'review_status' => $validated['review_status'] ?? null, 'comments' => $validated['comments'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-policy-reviews.index')->with('success', 'Record created.');
    }
    public function edit(GovernancePolicyReview $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-policy-reviews.form', compact('record'));
    }
    public function update(Request $request, GovernancePolicyReview $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'policy_name' => 'required|string|max:180',
            'version_reference' => 'required|string|max:180',
            'review_date' => 'nullable|date',
            'next_review_date' => 'nullable|date',
            'review_status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'comments' => 'nullable|string|max:5000',
        ]);
        $record->update(['policy_name' => $validated['policy_name'] ?? null, 'version_reference' => $validated['version_reference'] ?? null, 'review_date' => $validated['review_date'] ?? null, 'next_review_date' => $validated['next_review_date'] ?? null, 'review_status' => $validated['review_status'] ?? null, 'comments' => $validated['comments'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-policy-reviews.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernancePolicyReview $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-policy-reviews.index')->with('success', 'Record deleted.');
    }
}
