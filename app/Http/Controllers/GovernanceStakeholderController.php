<?php

namespace App\Http\Controllers;
use App\Models\GovernanceStakeholder;
use Illuminate\Http\Request;
class GovernanceStakeholderController extends Controller {
    public function index() {
        $records = GovernanceStakeholder::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-stakeholders.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-stakeholders.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'stakeholder_name' => 'required|string|max:180',
            'role_title' => 'required|string|max:180',
            'department' => 'required|string|max:180',
            'contact_email' => 'nullable|email|max:180',
            'involvement' => 'nullable|string|max:5000',
        ]);
        GovernanceStakeholder::create(['user_id' => auth()->id(), 'stakeholder_name' => $validated['stakeholder_name'] ?? null, 'role_title' => $validated['role_title'] ?? null, 'department' => $validated['department'] ?? null, 'contact_email' => $validated['contact_email'] ?? null, 'involvement' => $validated['involvement'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-stakeholders.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceStakeholder $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-stakeholders.form', compact('record'));
    }
    public function update(Request $request, GovernanceStakeholder $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'stakeholder_name' => 'required|string|max:180',
            'role_title' => 'required|string|max:180',
            'department' => 'required|string|max:180',
            'contact_email' => 'nullable|email|max:180',
            'involvement' => 'nullable|string|max:5000',
        ]);
        $record->update(['stakeholder_name' => $validated['stakeholder_name'] ?? null, 'role_title' => $validated['role_title'] ?? null, 'department' => $validated['department'] ?? null, 'contact_email' => $validated['contact_email'] ?? null, 'involvement' => $validated['involvement'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-stakeholders.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceStakeholder $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-stakeholders.index')->with('success', 'Record deleted.');
    }
}
