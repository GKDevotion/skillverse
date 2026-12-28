<?php

namespace App\Http\Controllers;

use App\Models\PrivacyPreferenceRecords;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyPreferenceRecordsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyPreferenceRecords::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-preference-records.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-preference-records.form', ['record' => new PrivacyPreferenceRecords()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyPreferenceRecords::create($data);
        return redirect()->route('privacy_preference_records.index')->with('success', 'Preference created successfully.');
    }

    public function edit(PrivacyPreferenceRecords $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-preference-records.form', compact('record'));
    }

    public function update(Request $request, PrivacyPreferenceRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_preference_records.index')->with('success', 'Preference updated successfully.');
    }

    public function destroy(PrivacyPreferenceRecords $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_preference_records.index')->with('success', 'Preference deleted successfully.');
    }

    private function authorizeOwner(PrivacyPreferenceRecords $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:Open,In Progress,Completed,On Hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
