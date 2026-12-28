<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestReconciliationRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestReconciliationRecordController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestReconciliationRecord::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-reconciliation-records.index', compact('records'));
    }
    public function create()
    {
        return view('privacy-request-reconciliation-records.form', ['record' => new PrivacyRequestReconciliationRecord()]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestReconciliationRecord::create($data);
        return redirect()->route('privacy.request.reconciliation.records.show', $record)->with('success', 'Record created successfully.');
    }
    public function show(PrivacyRequestReconciliationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-reconciliation-records.show', compact('record'));
    }
    public function edit(PrivacyRequestReconciliationRecord $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-reconciliation-records.form', compact('record'));
    }
    public function update(Request $request, PrivacyRequestReconciliationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.reconciliation.records.show', $record)->with('success', 'Record updated successfully.');
    }
    public function destroy(PrivacyRequestReconciliationRecord $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.reconciliation.records.index')->with('success', 'Record deleted successfully.');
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
    private function authorizeOwner(PrivacyRequestReconciliationRecord $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
