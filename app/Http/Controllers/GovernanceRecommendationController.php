<?php

namespace App\Http\Controllers;

use App\Models\GovernanceRecommendation;
use Illuminate\Http\Request;

class GovernanceRecommendationController extends Controller
{
    public function index()
    {
        $records = GovernanceRecommendation::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-recommendations.index', compact('records'));
    }

    public function create()
    {
        return view('focus-zone-retention-governance-recommendations.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'review_reference' => 'required|string|max:180',
            'recommendation' => 'nullable|string|max:5000',
            'priority' => 'required|in:Low,Medium,High,Critical',
            'owner_name' => 'required|string|max:180',
            'target_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceRecommendation::create(['user_id' => auth()->id(), 'review_reference' => $validated['review_reference'] ?? null, 'recommendation' => $validated['recommendation'] ?? null, 'priority' => $validated['priority'] ?? null, 'owner_name' => $validated['owner_name'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-recommendations.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceRecommendation $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus-zone-retention-governance-recommendations.form', compact('record'));
    }

    public function update(Request $request, GovernanceRecommendation $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'review_reference' => 'required|string|max:180',
            'recommendation' => 'nullable|string|max:5000',
            'priority' => 'required|in:Low,Medium,High,Critical',
            'owner_name' => 'required|string|max:180',
            'target_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['review_reference' => $validated['review_reference'] ?? null, 'recommendation' => $validated['recommendation'] ?? null, 'priority' => $validated['priority'] ?? null, 'owner_name' => $validated['owner_name'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-recommendations.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceRecommendation $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-recommendations.index')->with('success', 'Record deleted successfully.');
    }
}
