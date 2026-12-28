<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestRemediationActions;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestRemediationActionsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestRemediationActions::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-remediation-actions.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-remediation-actions.form', ['record' => new PrivacyRequestRemediationActions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestRemediationActions::create($data);

        return redirect()->route('privacy_request_remediation_actions.index')->with('success', 'Remediation action created successfully.');
    }

    public function edit(PrivacyRequestRemediationActions $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-remediation-actions.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestRemediationActions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_remediation_actions.index')->with('success', 'Remediation action updated successfully.');
    }

    public function destroy(PrivacyRequestRemediationActions $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_remediation_actions.index')->with('success', 'Remediation action deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestRemediationActions $record): void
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
