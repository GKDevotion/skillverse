<?php

namespace App\Http\Controllers;

use App\Models\GovernanceSignoff;
use Illuminate\Http\Request;

class GovernanceSignoffController extends Controller
{
    public function index()
    {
        $records = GovernanceSignoff::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-signoffs.index', compact('records'));
    }

    public function create()
    {
        return view('focus-zone-retention-governance-signoffs.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'review_reference' => 'required|string|max:180',
            'review_period' => 'required|string|max:180',
            'decision' => 'required|in:Approved,Approved with actions,Returned,Rejected',
            'signed_by' => 'required|string|max:180',
            'signed_at' => 'nullable|date',
            'comments' => 'nullable|string|max:5000',
        ]);
        GovernanceSignoff::create(['user_id' => auth()->id(), 'review_reference' => $validated['review_reference'] ?? null, 'review_period' => $validated['review_period'] ?? null, 'decision' => $validated['decision'] ?? null, 'signed_by' => $validated['signed_by'] ?? null, 'signed_at' => $validated['signed_at'] ?? null, 'comments' => $validated['comments'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-signoffs.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceSignoff $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus-zone-retention-governance-signoffs.form', compact('record'));
    }

    public function update(Request $request, GovernanceSignoff $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'review_reference' => 'required|string|max:180',
            'review_period' => 'required|string|max:180',
            'decision' => 'required|in:Approved,Approved with actions,Returned,Rejected',
            'signed_by' => 'required|string|max:180',
            'signed_at' => 'nullable|date',
            'comments' => 'nullable|string|max:5000',
        ]);
        $record->update(['review_reference' => $validated['review_reference'] ?? null, 'review_period' => $validated['review_period'] ?? null, 'decision' => $validated['decision'] ?? null, 'signed_by' => $validated['signed_by'] ?? null, 'signed_at' => $validated['signed_at'] ?? null, 'comments' => $validated['comments'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-signoffs.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceSignoff $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-signoffs.index')->with('success', 'Record deleted successfully.');
    }
}
