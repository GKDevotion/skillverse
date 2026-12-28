<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestExceptions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestExceptionsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestExceptions::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-exceptions.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-exceptions.form', ['record' => new PrivacyRequestExceptions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestExceptions::create($data);

        return redirect()->route('privacy_request_exceptions.index')->with('success', 'Exception created successfully.');
    }

    public function edit(PrivacyRequestExceptions $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-exceptions.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestExceptions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_exceptions.index')->with('success', 'Exception updated successfully.');
    }

    public function destroy(PrivacyRequestExceptions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_exceptions.index')->with('success', 'Exception deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestExceptions $record): void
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
