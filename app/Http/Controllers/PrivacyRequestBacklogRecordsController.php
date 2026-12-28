<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestBacklogRecords;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestBacklogRecordsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestBacklogRecords::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-backlog-records.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-backlog-records.form', ['record' => new PrivacyRequestBacklogRecords()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestBacklogRecords::create($data);

        return redirect()->route('privacy_request_backlog_records.index')->with('success', 'Backlog record created successfully.');
    }

    public function edit(PrivacyRequestBacklogRecords $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-backlog-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestBacklogRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_backlog_records.index')->with('success', 'Backlog record updated successfully.');
    }

    public function destroy(PrivacyRequestBacklogRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_backlog_records.index')->with('success', 'Backlog record deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestBacklogRecords $record): void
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
