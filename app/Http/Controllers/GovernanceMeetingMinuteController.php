<?php

namespace App\Http\Controllers;
use App\Models\GovernanceMeetingMinute;
use Illuminate\Http\Request;
class GovernanceMeetingMinuteController extends Controller {
    public function index() {
        $records = GovernanceMeetingMinute::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-meeting-minutes.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-meeting-minutes.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'meeting_title' => 'required|string|max:180',
            'meeting_date' => 'nullable|date',
            'attendees' => 'nullable|string|max:5000',
            'decisions' => 'nullable|string|max:5000',
            'follow_up' => 'nullable|string|max:5000',
        ]);
        GovernanceMeetingMinute::create(['user_id' => auth()->id(), 'meeting_title' => $validated['meeting_title'] ?? null, 'meeting_date' => $validated['meeting_date'] ?? null, 'attendees' => $validated['attendees'] ?? null, 'decisions' => $validated['decisions'] ?? null, 'follow_up' => $validated['follow_up'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-meeting-minutes.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceMeetingMinute $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-meeting-minutes.form', compact('record'));
    }
    public function update(Request $request, GovernanceMeetingMinute $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'meeting_title' => 'required|string|max:180',
            'meeting_date' => 'nullable|date',
            'attendees' => 'nullable|string|max:5000',
            'decisions' => 'nullable|string|max:5000',
            'follow_up' => 'nullable|string|max:5000',
        ]);
        $record->update(['meeting_title' => $validated['meeting_title'] ?? null, 'meeting_date' => $validated['meeting_date'] ?? null, 'attendees' => $validated['attendees'] ?? null, 'decisions' => $validated['decisions'] ?? null, 'follow_up' => $validated['follow_up'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-meeting-minutes.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceMeetingMinute $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-meeting-minutes.index')->with('success', 'Record deleted.');
    }
}
