<?php

namespace App\Http\Controllers;

use App\Models\PrivacySubprocessorChanges;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacySubprocessorChangesController extends Controller
{
    public function index(): View
    {
        $records = PrivacySubprocessorChanges::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-subprocessor-changes.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-subprocessor-changes.form', ['record' => new PrivacySubprocessorChanges()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacySubprocessorChanges::create($data);
        return redirect()->route('privacy_subprocessor_changes.index')->with('success', 'Subprocessor change created successfully.');
    }

    public function edit(PrivacySubprocessorChanges $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-subprocessor-changes.form', compact('record'));
    }

    public function update(Request $request, PrivacySubprocessorChanges $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_subprocessor_changes.index')->with('success', 'Subprocessor change updated successfully.');
    }

    public function destroy(PrivacySubprocessorChanges $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_subprocessor_changes.index')->with('success', 'Subprocessor change deleted successfully.');
    }

    private function authorizeOwner(PrivacySubprocessorChanges $record): void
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
