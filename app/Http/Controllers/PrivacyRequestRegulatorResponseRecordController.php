<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestRegulatorResponseRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestRegulatorResponseRecordController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestRegulatorResponseRecord::where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('privacy-request-regulator-response-records.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-regulator-response-records.form', ['record' => new PrivacyRequestRegulatorResponseRecord()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestRegulatorResponseRecord::create($data);

        return redirect()->route('privacy.request.regulator.response.records.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestRegulatorResponseRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-regulator-response-records.show', compact('record'));
    }

    public function edit(PrivacyRequestRegulatorResponseRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-regulator-response-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestRegulatorResponseRecord $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request, $record));

        return redirect()->route('privacy.request.regulator.response.records.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestRegulatorResponseRecord $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.regulator.response.records.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request, ?PrivacyRequestRegulatorResponseRecord $record = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestRegulatorResponseRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
