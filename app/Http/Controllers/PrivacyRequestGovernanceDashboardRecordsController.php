<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestGovernanceDashboardRecords;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestGovernanceDashboardRecordsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestGovernanceDashboardRecords::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-governance-dashboard-records.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-governance-dashboard-records.form', ['record' => new PrivacyRequestGovernanceDashboardRecords()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestGovernanceDashboardRecords::create($data);

        return redirect()->route('privacy_request_governance_dashboard_records.index')->with('success', 'Dashboard record created successfully.');
    }

    public function edit(PrivacyRequestGovernanceDashboardRecords $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-governance-dashboard-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestGovernanceDashboardRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_governance_dashboard_records.index')->with('success', 'Dashboard record updated successfully.');
    }

    public function destroy(PrivacyRequestGovernanceDashboardRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_governance_dashboard_records.index')->with('success', 'Dashboard record deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestGovernanceDashboardRecords $record): void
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
