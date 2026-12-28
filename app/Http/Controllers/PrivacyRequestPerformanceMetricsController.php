<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestPerformanceMetrics;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestPerformanceMetricsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestPerformanceMetrics::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-performance-metrics.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-performance-metrics.form', ['record' => new PrivacyRequestPerformanceMetrics()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestPerformanceMetrics::create($data);

        return redirect()->route('privacy_request_performance_metrics.index')->with('success', 'Performance metric created successfully.');
    }

    public function edit(PrivacyRequestPerformanceMetrics $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-performance-metrics.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestPerformanceMetrics $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_performance_metrics.index')->with('success', 'Performance metric updated successfully.');
    }

    public function destroy(PrivacyRequestPerformanceMetrics $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_performance_metrics.index')->with('success', 'Performance metric deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestPerformanceMetrics $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:Open,In Progress,Completed,On Hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
