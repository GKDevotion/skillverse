<?php

namespace App\Http\Controllers;

use App\Models\GovernanceKpi;
use Illuminate\Http\Request;

class GovernanceKpiController extends Controller
{
    public function index()
    {
        $records = GovernanceKpi::where('user_id', auth()->id())->latest()->paginate(15);
        return view('focus_zone_retention_governance_kpis.index', compact('records'));
    }

    public function create()
    {
        return view('focus_zone_retention_governance_kpis.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kpi_name' => 'required|string|max:180',
            'measurement_unit' => 'required|string|max:180',
            'target_value' => 'nullable|numeric|min:0',
            'actual_value' => 'nullable|numeric|min:0',
            'measurement_date' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);
        GovernanceKpi::create(['user_id' => auth()->id(), 'kpi_name' => $validated['kpi_name'] ?? null, 'measurement_unit' => $validated['measurement_unit'] ?? null, 'target_value' => $validated['target_value'] ?? null, 'actual_value' => $validated['actual_value'] ?? null, 'measurement_date' => $validated['measurement_date'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_kpis.index')->with('success', 'Record created successfully.');
    }

    public function edit(GovernanceKpi $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        return view('focus_zone_retention_governance_kpis.form', compact('record'));
    }

    public function update(Request $request, GovernanceKpi $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $validated = $request->validate([
            'kpi_name' => 'required|string|max:180',
            'measurement_unit' => 'required|string|max:180',
            'target_value' => 'nullable|numeric|min:0',
            'actual_value' => 'nullable|numeric|min:0',
            'measurement_date' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);
        $record->update(['kpi_name' => $validated['kpi_name'] ?? null, 'measurement_unit' => $validated['measurement_unit'] ?? null, 'target_value' => $validated['target_value'] ?? null, 'actual_value' => $validated['actual_value'] ?? null, 'measurement_date' => $validated['measurement_date'] ?? null, 'notes' => $validated['notes'] ?? null]);
        return redirect()->route('focus_zone_retention_governance_kpis.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(GovernanceKpi $record)
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
        $record->delete();
        return redirect()->route('focus_zone_retention_governance_kpis.index')->with('success', 'Record deleted successfully.');
    }
}
