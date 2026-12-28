<?php

namespace App\Http\Controllers;

use App\Models\PrivacyConsentWithdrawals;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyConsentWithdrawalsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyConsentWithdrawals::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-consent-withdrawals.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-consent-withdrawals.form', ['record' => new PrivacyConsentWithdrawals()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyConsentWithdrawals::create($data);
        return redirect()->route('privacy_consent_withdrawals.index')->with('success', 'Consent withdrawal created successfully.');
    }

    public function edit(PrivacyConsentWithdrawals $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-consent-withdrawals.form', compact('record'));
    }

    public function update(Request $request, PrivacyConsentWithdrawals $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy_consent_withdrawals.index')->with('success', 'Consent withdrawal updated successfully.');
    }

    public function destroy(PrivacyConsentWithdrawals $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy_consent_withdrawals.index')->with('success', 'Consent withdrawal deleted successfully.');
    }

    private function authorizeOwner(PrivacyConsentWithdrawals $record): void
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
