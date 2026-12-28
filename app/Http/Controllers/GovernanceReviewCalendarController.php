<?php

namespace App\Http\Controllers;

use App\Models\GovernanceReviewCalendar;
use Illuminate\Http\Request;

class GovernanceReviewCalendarController extends Controller
{
    public function index()
    {
        $records = GovernanceReviewCalendar::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_review_calendar.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_review_calendar.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'review_title' => 'required|string|max:180',
            'review_type' => 'required|string|max:180',
            'scheduled_date' => 'nullable|date',
            'review_owner' => 'required|string|max:180',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'notes' => 'nullable|string|max:5000',
        ]);
        GovernanceReviewCalendar::create(['user_id' => auth()->id(), 'review_title' => $validated['review_title'] ?? null, 'review_type' => $validated['review_type'] ?? null, 'scheduled_date' => $validated['scheduled_date'] ?? null, 'review_owner' => $validated['review_owner'] ?? null, 'status' => $validated['status'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_review_calendar.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceReviewCalendar $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_review_calendar.form', compact('record'));
    }

    public function update(Request $request, GovernanceReviewCalendar $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'review_title' => 'required|string|max:180',
            'review_type' => 'required|string|max:180',
            'scheduled_date' => 'nullable|date',
            'review_owner' => 'required|string|max:180',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
            'notes' => 'nullable|string|max:5000',
        ]);
        $record->update(['review_title' => $validated['review_title'] ?? null, 'review_type' => $validated['review_type'] ?? null, 'scheduled_date' => $validated['scheduled_date'] ?? null, 'review_owner' => $validated['review_owner'] ?? null, 'status' => $validated['status'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_review_calendar.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceReviewCalendar $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_review_calendar.index')->with('success', 'Record deleted successfully.');
    }
}
