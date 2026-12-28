<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestDeadlineExtensions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestDeadlineExtensionsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestDeadlineExtensions::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-deadline-extensions.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-deadline-extensions.form', ['record' => new PrivacyRequestDeadlineExtensions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestDeadlineExtensions::create($data);

        return redirect()->route('privacy_request_deadline_extensions.index')->with('success', 'Deadline extension created successfully.');
    }

    public function edit(PrivacyRequestDeadlineExtensions $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-deadline-extensions.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestDeadlineExtensions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_deadline_extensions.index')->with('success', 'Deadline extension updated successfully.');
    }

    public function destroy(PrivacyRequestDeadlineExtensions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_deadline_extensions.index')->with('success', 'Deadline extension deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestDeadlineExtensions $record): void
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
