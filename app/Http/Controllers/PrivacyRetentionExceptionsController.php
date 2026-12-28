<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRetentionExceptions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRetentionExceptionsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRetentionExceptions::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-retention-exceptions.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-retention-exceptions.form', ['record' => new PrivacyRetentionExceptions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRetentionExceptions::create($data);

        return redirect()->route('privacy_retention_exceptions.index')->with('success', 'Retention exception created successfully.');
    }

    public function edit(PrivacyRetentionExceptions $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-retention-exceptions.form', compact('record'));
    }

    public function update(Request $request, PrivacyRetentionExceptions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_retention_exceptions.index')->with('success', 'Retention exception updated successfully.');
    }

    public function destroy(PrivacyRetentionExceptions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_retention_exceptions.index')->with('success', 'Retention exception deleted successfully.');
    }

    private function authorizeOwner(PrivacyRetentionExceptions $record): void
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
