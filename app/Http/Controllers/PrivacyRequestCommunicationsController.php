<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestCommunications;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestCommunicationsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestCommunications::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-communications.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-communications.form', ['record' => new PrivacyRequestCommunications()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestCommunications::create($data);

        return redirect()->route('privacy_request_communications.index')->with('success', 'Communication created successfully.');
    }

    public function edit(PrivacyRequestCommunications $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-communications.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestCommunications $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_communications.index')->with('success', 'Communication updated successfully.');
    }

    public function destroy(PrivacyRequestCommunications $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_communications.index')->with('success', 'Communication deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestCommunications $record): void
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
