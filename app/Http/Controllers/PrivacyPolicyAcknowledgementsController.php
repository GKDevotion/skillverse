<?php

namespace App\Http\Controllers;

use App\Models\PrivacyPolicyAcknowledgements;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyPolicyAcknowledgementsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyPolicyAcknowledgements::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-policy-acknowledgements.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-policy-acknowledgements.form', ['record' => new PrivacyPolicyAcknowledgements()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyPolicyAcknowledgements::create($data);
        return redirect()->route('privacy_policy_acknowledgements.index')->with('success', 'Acknowledgement created successfully.');
    }

    public function edit(PrivacyPolicyAcknowledgements $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-policy-acknowledgements.form', compact('record'));
    }

    public function update(Request $request, PrivacyPolicyAcknowledgements $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_policy_acknowledgements.index')->with('success', 'Acknowledgement updated successfully.');
    }

    public function destroy(PrivacyPolicyAcknowledgements $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_policy_acknowledgements.index')->with('success', 'Acknowledgement deleted successfully.');
    }

    private function authorizeOwner(PrivacyPolicyAcknowledgements $record): void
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
