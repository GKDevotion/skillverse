<?php
namespace App\Http\Controllers;

use App\Models\PrivacyRequestDataMatchingRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestDataMatchingRecordController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestDataMatchingRecord::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-data-matching-records.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-data-matching-records.form', ['record' => new PrivacyRequestDataMatchingRecord()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestDataMatchingRecord::create($data);
        return redirect()->route('privacy.request.data.matching.records.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestDataMatchingRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-data-matching-records.show', compact('record'));
    }

    public function edit(PrivacyRequestDataMatchingRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-data-matching-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestDataMatchingRecord $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.data.matching.records.show', $record)->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestDataMatchingRecord $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.data.matching.records.index')->with('success', 'Record deleted successfully.');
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

    private function authorizeOwner(PrivacyRequestDataMatchingRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
