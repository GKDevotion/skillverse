<?php

namespace App\Http\Controllers;
use App\Models\GovernanceCommunication;
use Illuminate\Http\Request;
class GovernanceCommunicationController extends Controller {
    public function index() {
        $records = GovernanceCommunication::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-communications.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-communications.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'subject' => 'required|string|max:180',
            'audience' => 'required|string|max:180',
            'channel' => 'required|string|max:180',
            'sent_date' => 'nullable|date',
            'message_summary' => 'nullable|string|max:5000',
        ]);
        GovernanceCommunication::create(['user_id' => auth()->id(), 'subject' => $validated['subject'] ?? null, 'audience' => $validated['audience'] ?? null, 'channel' => $validated['channel'] ?? null, 'sent_date' => $validated['sent_date'] ?? null, 'message_summary' => $validated['message_summary'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-communications.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceCommunication $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-communications.form', compact('record'));
    }
    public function update(Request $request, GovernanceCommunication $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'subject' => 'required|string|max:180',
            'audience' => 'required|string|max:180',
            'channel' => 'required|string|max:180',
            'sent_date' => 'nullable|date',
            'message_summary' => 'nullable|string|max:5000',
        ]);
        $record->update(['subject' => $validated['subject'] ?? null, 'audience' => $validated['audience'] ?? null, 'channel' => $validated['channel'] ?? null, 'sent_date' => $validated['sent_date'] ?? null, 'message_summary' => $validated['message_summary'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-communications.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceCommunication $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-communications.index')->with('success', 'Record deleted.');
    }
}
