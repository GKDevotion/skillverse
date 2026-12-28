<?php
namespace App\Http\Controllers;
use App\Models\PrivacyRequestFollowupSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PrivacyRequestFollowupScheduleController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestFollowupSchedule::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-followup-schedules.index', compact('records'));
    }
    public function create()
    {
        return view('privacy-request-followup-schedules.form', ['record' => new PrivacyRequestFollowupSchedule()]);
    }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestFollowupSchedule::create($data);
        return redirect()->route('privacy.request.followup.schedules.show', $record)->with('success', 'Record created successfully.');
    }
    public function show(PrivacyRequestFollowupSchedule $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-followup-schedules.show', compact('record'));
    }
    public function edit(PrivacyRequestFollowupSchedule $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-followup-schedules.form', compact('record'));
    }
    public function update(Request $request, PrivacyRequestFollowupSchedule $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.followup.schedules.show', $record)->with('success', 'Record updated successfully.');
    }
    public function destroy(PrivacyRequestFollowupSchedule $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.followup.schedules.index')->with('success', 'Record deleted successfully.');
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
    private function authorizeOwner(PrivacyRequestFollowupSchedule $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
