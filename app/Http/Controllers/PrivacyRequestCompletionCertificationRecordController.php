<?php
namespace App\Http\Controllers;

use App\Models\PrivacyRequestCompletionCertificationRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestCompletionCertificationRecordController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestCompletionCertificationRecord::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-completion-certification-records.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-completion-certification-records.form', ['record' => new PrivacyRequestCompletionCertificationRecord()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestCompletionCertificationRecord::create($data);
        return redirect()->route('privacy.request.completion.certification.records.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestCompletionCertificationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-completion-certification-records.show', compact('record'));
    }

    public function edit(PrivacyRequestCompletionCertificationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-completion-certification-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestCompletionCertificationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.completion.certification.records.show', $record)->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestCompletionCertificationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.completion.certification.records.index')->with('success', 'Record deleted successfully.');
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

    private function authorizeOwner(PrivacyRequestCompletionCertificationRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
