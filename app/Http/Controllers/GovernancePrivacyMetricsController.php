<?php

namespace App\Http\Controllers;

use App\Models\GovernancePrivacyMetrics;
use Illuminate\Http\Request;

class GovernancePrivacyMetricsController extends Controller
{
    public function index()
    {
        $records = GovernancePrivacyMetrics::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-privacy-metrics.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-privacy-metrics.form', ['record' => new GovernancePrivacyMetrics()]);
    }

    public function store(Request $request)
    {
        GovernancePrivacyMetrics::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-privacy-metrics.index')->with('success', 'Privacy metric created successfully.');
    }

    public function edit(GovernancePrivacyMetrics $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-privacy-metrics.form', compact('record'));
    }

    public function update(Request $request, GovernancePrivacyMetrics $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-privacy-metrics.index')->with('success', 'Privacy metric updated successfully.');
    }

    public function destroy(GovernancePrivacyMetrics $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-privacy-metrics.index')->with('success', 'Privacy metric deleted successfully.');
    }

    private function authorizeOwner(GovernancePrivacyMetrics $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_review,approved,rejected,closed'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:5000'],
            'resolution' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
