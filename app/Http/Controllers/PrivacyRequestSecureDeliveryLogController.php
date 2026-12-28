<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestSecureDeliveryLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestSecureDeliveryLogController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestSecureDeliveryLog::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-secure-delivery-logs.index', compact('records'));
    }
    public function create()
    {
        return view('privacy-request-secure-delivery-logs.form', ['record' => new PrivacyRequestSecureDeliveryLog()]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestSecureDeliveryLog::create($data);
        return redirect()->route('privacy.request.secure.delivery.logs.show', $record)->with('success', 'Record created successfully.');
    }
    public function show(PrivacyRequestSecureDeliveryLog $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-secure-delivery-logs.show', compact('record'));
    }
    public function edit(PrivacyRequestSecureDeliveryLog $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-secure-delivery-logs.form', compact('record'));
    }
    public function update(Request $request, PrivacyRequestSecureDeliveryLog $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.secure.delivery.logs.show', $record)->with('success', 'Record updated successfully.');
    }
    public function destroy(PrivacyRequestSecureDeliveryLog $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.secure.delivery.logs.index')->with('success', 'Record deleted successfully.');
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
    private function authorizeOwner(PrivacyRequestSecureDeliveryLog $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
