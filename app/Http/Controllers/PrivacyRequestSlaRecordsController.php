<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestSlaRecords;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestSlaRecordsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestSlaRecords::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-sla-records.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-sla-records.form', ['record' => new PrivacyRequestSlaRecords()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestSlaRecords::create($data);

        return redirect()->route('privacy_request_sla_records.index')->with('success', 'SLA record created successfully.');
    }

    public function edit(PrivacyRequestSlaRecords $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-request-sla-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestSlaRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_sla_records.index')->with('success', 'SLA record updated successfully.');
    }

    public function destroy(PrivacyRequestSlaRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_sla_records.index')->with('success', 'SLA record deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestSlaRecords $record): void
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
