<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestWorkloadAllocation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestWorkloadAllocationController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestWorkloadAllocation::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-workload-allocations.index', compact('records'));
    }
    public function create()
    {
        return view('privacy-request-workload-allocations.form', ['record' => new PrivacyRequestWorkloadAllocation()]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestWorkloadAllocation::create($data);
        return redirect()->route('privacy.request.workload.allocations.show', $record)->with('success', 'Record created successfully.');
    }
    public function show(PrivacyRequestWorkloadAllocation $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-workload-allocations.show', compact('record'));
    }
    public function edit(PrivacyRequestWorkloadAllocation $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-workload-allocations.form', compact('record'));
    }
    public function update(Request $request, PrivacyRequestWorkloadAllocation $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.workload.allocations.show', $record)->with('success', 'Record updated successfully.');
    }
    public function destroy(PrivacyRequestWorkloadAllocation $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.workload.allocations.index')->with('success', 'Record deleted successfully.');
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
    private function authorizeOwner(PrivacyRequestWorkloadAllocation $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
