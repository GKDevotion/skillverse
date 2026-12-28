<?php

namespace App\Http\Controllers;
use App\Models\GovernanceAnnualPlan;
use Illuminate\Http\Request;
class GovernanceAnnualPlanController extends Controller {
    public function index() {
        $records = GovernanceAnnualPlan::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus-zone-retention-governance-annual-plans.index', compact('records'));
    }
    public function create() { return view('focus-zone-retention-governance-annual-plans.form'); }
    public function store(Request $request) {
        $validated = $request->validate([
            'plan_year' => 'required|string|max:180',
            'objective' => 'nullable|string|max:5000',
            'owner_name' => 'required|string|max:180',
            'target_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        GovernanceAnnualPlan::create(['user_id' => auth()->id(), 'plan_year' => $validated['plan_year'] ?? null, 'objective' => $validated['objective'] ?? null, 'owner_name' => $validated['owner_name'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-annual-plans.index')->with('success', 'Record created.');
    }
    public function edit(GovernanceAnnualPlan $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        return view('focus-zone-retention-governance-annual-plans.form', compact('record'));
    }
    public function update(Request $request, GovernanceAnnualPlan $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $validated = $request->validate([
            'plan_year' => 'required|string|max:180',
            'objective' => 'nullable|string|max:5000',
            'owner_name' => 'required|string|max:180',
            'target_date' => 'nullable|date',
            'status' => 'required|in:Draft,In Progress,Completed,On Hold',
        ]);
        $record->update(['plan_year' => $validated['plan_year'] ?? null, 'objective' => $validated['objective'] ?? null, 'owner_name' => $validated['owner_name'] ?? null, 'target_date' => $validated['target_date'] ?? null, 'status' => $validated['status'] ?? null]);
        return redirect()->route('focus-zone-retention-governance-annual-plans.index')->with('success', 'Record updated.');
    }
    public function destroy(GovernanceAnnualPlan $record) {
        abort_unless((int)$record->user_id === (int)auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus-zone-retention-governance-annual-plans.index')->with('success', 'Record deleted.');
    }
}
