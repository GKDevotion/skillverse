<?php

namespace App\Http\Controllers;
use App\Models\GovernanceComplianceCheck;
use Illuminate\Http\Request;
class GovernanceComplianceCheckController extends Controller {
    public function index() {
        $records = GovernanceComplianceCheck::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-compliance-checks.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-compliance-checks.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'control_reference' => 'required|string|max:180',
            'check_description' => 'nullable|string|max:5000',
            'check_date' => 'nullable|date',
            'result' => 'required|in:Accepted,Needs revision,Rejected,Not applicable',
            'remediation_notes' => 'nullable|string|max:5000',
        ]);
        GovernanceComplianceCheck::create(['user_id' => auth()->id(), 'control_reference' => $validated['control_reference'] ?? null, 'check_description' => $validated['check_description'] ?? null, 'check_date' => $validated['check_date'] ?? null, 'result' => $validated['result'] ?? null, 'remediation_notes' => $validated['remediation_notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-compliance-checks.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceComplianceCheck $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-compliance-checks.form', compact('record'));
    }
    public function update(Request $request, GovernanceComplianceCheck $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'control_reference' => 'required|string|max:180',
            'check_description' => 'nullable|string|max:5000',
            'check_date' => 'nullable|date',
            'result' => 'required|in:Accepted,Needs revision,Rejected,Not applicable',
            'remediation_notes' => 'nullable|string|max:5000',
        ]);
        $record->update(['control_reference' => $validated['control_reference'] ?? null, 'check_description' => $validated['check_description'] ?? null, 'check_date' => $validated['check_date'] ?? null, 'result' => $validated['result'] ?? null, 'remediation_notes' => $validated['remediation_notes'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-compliance-checks.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceComplianceCheck $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-compliance-checks.index')->with('success', 'Record deleted.');
    }
}
