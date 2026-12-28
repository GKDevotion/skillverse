<?php

namespace App\Http\Controllers;

use App\Models\PrivacyComplaintRecords;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyComplaintRecordsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyComplaintRecords::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-complaint-records.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-complaint-records.form', ['record' => new PrivacyComplaintRecords()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyComplaintRecords::create($data);

        return redirect()->route('privacy_complaint_records.index')->with('success', 'Complaint created successfully.');
    }

    public function edit(PrivacyComplaintRecords $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-complaint-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyComplaintRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_complaint_records.index')->with('success', 'Complaint updated successfully.');
    }

    public function destroy(PrivacyComplaintRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_complaint_records.index')->with('success', 'Complaint deleted successfully.');
    }

    private function authorizeOwner(PrivacyComplaintRecords $record): void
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
