<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestTrendAnalysis;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestTrendAnalysisController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestTrendAnalysis::where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('privacy-request-trend-analyses.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-trend-analyses.form', ['record' => new PrivacyRequestTrendAnalysis()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestTrendAnalysis::create($data);

        return redirect()->route('privacy.request.trend.analyses.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestTrendAnalysis $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-trend-analyses.show', compact('record'));
    }

    public function edit(PrivacyRequestTrendAnalysis $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-trend-analyses.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestTrendAnalysis $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request, $record));

        return redirect()->route('privacy.request.trend.analyses.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestTrendAnalysis $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.trend.analyses.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request, ?PrivacyRequestTrendAnalysis $record = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestTrendAnalysis $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
