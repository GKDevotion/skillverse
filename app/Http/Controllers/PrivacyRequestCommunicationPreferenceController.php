<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestCommunicationPreference;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestCommunicationPreferenceController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestCommunicationPreference::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-communication-preferences.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-communication-preferences.form', ['record' => new PrivacyRequestCommunicationPreference()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestCommunicationPreference::create($data);

        return redirect()->route('privacy.request.communication.preferences.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestCommunicationPreference $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-communication-preferences.show', compact('record'));
    }

    public function edit(PrivacyRequestCommunicationPreference $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-communication-preferences.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestCommunicationPreference $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy.request.communication.preferences.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestCommunicationPreference $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.communication.preferences.index')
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

    private function authorizeOwner(PrivacyRequestCommunicationPreference $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
