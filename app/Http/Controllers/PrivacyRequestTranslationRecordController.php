<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestTranslationRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestTranslationRecordController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestTranslationRecord::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-translation-records.index', compact('records'));
    }
    public function create()
    {
        return view('privacy-request-translation-records.form', ['record' => new PrivacyRequestTranslationRecord()]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestTranslationRecord::create($data);
        return redirect()->route('privacy.request.translation.records.show', $record)->with('success', 'Record created successfully.');
    }
    public function show(PrivacyRequestTranslationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-translation-records.show', compact('record'));
    }
    public function edit(PrivacyRequestTranslationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-translation-records.form', compact('record'));
    }
    public function update(Request $request, PrivacyRequestTranslationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.translation.records.show', $record)->with('success', 'Record updated successfully.');
    }
    public function destroy(PrivacyRequestTranslationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.translation.records.index')->with('success', 'Record deleted successfully.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required','string','max:180'],
            'reference_code' => ['nullable','string','max:80'],
            'status' => ['required', Rule::in(['draft','in_progress','completed','on_hold'])],
            'due_date' => ['nullable','date'],
            'notes' => ['nullable','string','max:5000'],
        ]);
    }
    private function authorizeOwner(PrivacyRequestTranslationRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
