<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestDecisionLogs;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestDecisionLogsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestDecisionLogs::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-decision-logs.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-decision-logs.form', ['record' => new PrivacyRequestDecisionLogs()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestDecisionLogs::create($data);

        return redirect()->route('privacy_request_decision_logs.index')->with('success', 'Decision created successfully.');
    }

    public function edit(PrivacyRequestDecisionLogs $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-decision-logs.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestDecisionLogs $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_decision_logs.index')->with('success', 'Decision updated successfully.');
    }

    public function destroy(PrivacyRequestDecisionLogs $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_decision_logs.index')->with('success', 'Decision deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestDecisionLogs $record): void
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
