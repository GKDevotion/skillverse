<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestCaseTransferRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestCaseTransferRecordController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestCaseTransferRecord::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-case-transfer-records.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-case-transfer-records.form', ['record' => new PrivacyRequestCaseTransferRecord()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestCaseTransferRecord::create($data);

        return redirect()->route('privacy.request.case.transfer.records.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestCaseTransferRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-case-transfer-records.show', compact('record'));
    }

    public function edit(PrivacyRequestCaseTransferRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-case-transfer-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestCaseTransferRecord $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy.request.case.transfer.records.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestCaseTransferRecord $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.case.transfer.records.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestCaseTransferRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
