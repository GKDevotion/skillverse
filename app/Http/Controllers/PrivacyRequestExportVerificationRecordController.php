<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestExportVerificationRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestExportVerificationRecordController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestExportVerificationRecord::where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('privacy-request-export-verification-records.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-export-verification-records.form', ['record' => new PrivacyRequestExportVerificationRecord()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestExportVerificationRecord::create($data);

        return redirect()->route('privacy.request.export.verification.records.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestExportVerificationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-export-verification-records.show', compact('record'));
    }

    public function edit(PrivacyRequestExportVerificationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-export-verification-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestExportVerificationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request, $record));

        return redirect()->route('privacy.request.export.verification.records.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestExportVerificationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.export.verification.records.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request, ?PrivacyRequestExportVerificationRecord $record = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestExportVerificationRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
