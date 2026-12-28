<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestIdentityVerifications;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestIdentityVerificationsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestIdentityVerifications::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-identity-verifications.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-identity-verifications.form', ['record' => new PrivacyRequestIdentityVerifications()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestIdentityVerifications::create($data);

        return redirect()->route('privacy_request_identity_verifications.index')->with('success', 'Identity verification created successfully.');
    }

    public function edit(PrivacyRequestIdentityVerifications $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-identity-verifications.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestIdentityVerifications $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_identity_verifications.index')->with('success', 'Identity verification updated successfully.');
    }

    public function destroy(PrivacyRequestIdentityVerifications $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_identity_verifications.index')->with('success', 'Identity verification deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestIdentityVerifications $record): void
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
