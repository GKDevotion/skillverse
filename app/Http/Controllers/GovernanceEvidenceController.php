<?php

namespace App\Http\Controllers;

use App\Models\GovernanceEvidence;
use Illuminate\Http\Request;

class GovernanceEvidenceController extends Controller
{
    public function index()
    {
        $records = GovernanceEvidence::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-evidence.index', compact('records'));
    }

    public function create()
    {
        return view('focus-zone-retention-governance-evidence.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'review_reference' => 'required|string|max:180',
            'evidence_type' => 'required|string|max:180',
            'title' => 'required|string|max:180',
            'description' => 'nullable|string|max:5000',
            'evidence_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceEvidence::create(['user_id' => auth()->id(), 'review_reference' => $validated['review_reference'] ?? null, 'evidence_type' => $validated['evidence_type'] ?? null, 'title' => $validated['title'] ?? null, 'description' => $validated['description'] ?? null, 'evidence_date' => $validated['evidence_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-evidence.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceEvidence $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus-zone-retention-governance-evidence.form', compact('record'));
    }

    public function update(Request $request, GovernanceEvidence $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'review_reference' => 'required|string|max:180',
            'evidence_type' => 'required|string|max:180',
            'title' => 'required|string|max:180',
            'description' => 'nullable|string|max:5000',
            'evidence_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['review_reference' => $validated['review_reference'] ?? null, 'evidence_type' => $validated['evidence_type'] ?? null, 'title' => $validated['title'] ?? null, 'description' => $validated['description'] ?? null, 'evidence_date' => $validated['evidence_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-evidence.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceEvidence $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-evidence.index')->with('success', 'Record deleted successfully.');
    }
}
