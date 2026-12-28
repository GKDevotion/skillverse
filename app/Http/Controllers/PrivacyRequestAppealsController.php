<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestAppeals;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestAppealsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestAppeals::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-appeals.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-appeals.form', ['record' => new PrivacyRequestAppeals()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestAppeals::create($data);

        return redirect()->route('privacy_request_appeals.index')->with('success', 'Appeal created successfully.');
    }

    public function edit(PrivacyRequestAppeals $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-appeals.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestAppeals $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_appeals.index')->with('success', 'Appeal updated successfully.');
    }

    public function destroy(PrivacyRequestAppeals $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_appeals.index')->with('success', 'Appeal deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestAppeals $record): void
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
