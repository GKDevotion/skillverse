<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestThirdPartyCoordinationLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestThirdPartyCoordinationLogController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestThirdPartyCoordinationLog::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-third-party-coordination-logs.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-third-party-coordination-logs.form', ['record' => new PrivacyRequestThirdPartyCoordinationLog()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestThirdPartyCoordinationLog::create($data);

        return redirect()->route('privacy.request.third.party.coordination.logs.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestThirdPartyCoordinationLog $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-third-party-coordination-logs.show', compact('record'));
    }

    public function edit(PrivacyRequestThirdPartyCoordinationLog $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-third-party-coordination-logs.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestThirdPartyCoordinationLog $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy.request.third.party.coordination.logs.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestThirdPartyCoordinationLog $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.third.party.coordination.logs.index')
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

    private function authorizeOwner(PrivacyRequestThirdPartyCoordinationLog $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
