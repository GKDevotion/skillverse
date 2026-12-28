<?php

namespace App\Http\Controllers;

use App\Models\GovernanceRisk;
use Illuminate\Http\Request;

class GovernanceRiskController extends Controller
{
    public function index(Request $request)
    {
        $items = GovernanceRisk::where('user_id', $request->user()->id)
            ->latest()->paginate(15);

        return view('focus-zone-retention-governance-risks.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'risk_reference' => ['nullable', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'likelihood' => ['required', 'in:rare,unlikely,possible,likely,almost_certain'],
            'impact' => ['required', 'in:minor,moderate,major,severe'],
            'risk_level' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:identified,mitigating,accepted,closed'],
            'mitigation_plan' => ['nullable', 'string', 'max:5000'],
            'review_date' => ['nullable', 'date'],
        ]);

        GovernanceRisk::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('focus-zone-retention-governance-risks.index')
            ->with('success', 'Governance risk recorded.');
    }

    public function update(Request $request, GovernanceRisk $risk)
    {
        abort_unless((int) $risk->user_id === (int) $request->user()->id, 403);

        $data = $request->validate([
            'risk_reference' => ['nullable', 'string', 'max:40'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:5000'],
            'likelihood' => ['required', 'in:rare,unlikely,possible,likely,almost_certain'],
            'impact' => ['required', 'in:minor,moderate,major,severe'],
            'risk_level' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:identified,mitigating,accepted,closed'],
            'mitigation_plan' => ['nullable', 'string', 'max:5000'],
            'review_date' => ['nullable', 'date'],
        ]);

        $risk->update($data);

        return back()->with('success', 'Governance risk updated.');
    }
}
