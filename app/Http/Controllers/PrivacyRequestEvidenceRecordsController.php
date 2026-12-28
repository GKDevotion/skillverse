<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestEvidenceRecords;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestEvidenceRecordsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestEvidenceRecords::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-evidence-records.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-evidence-records.form', ['record' => new PrivacyRequestEvidenceRecords()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestEvidenceRecords::create($data);

        return redirect()->route('privacy_request_evidence_records.index')->with('success', 'Evidence record created successfully.');
    }

    public function edit(PrivacyRequestEvidenceRecords $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-evidence-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestEvidenceRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_evidence_records.index')->with('success', 'Evidence record updated successfully.');
    }

    public function destroy(PrivacyRequestEvidenceRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_evidence_records.index')->with('success', 'Evidence record deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestEvidenceRecords $record): void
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
