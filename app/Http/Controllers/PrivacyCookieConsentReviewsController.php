<?php

namespace App\Http\Controllers;

use App\Models\PrivacyCookieConsentReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyCookieConsentReviewsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyCookieConsentReviews::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-cookie-consent-reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-cookie-consent-reviews.form', ['record' => new PrivacyCookieConsentReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyCookieConsentReviews::create($data);

        return redirect()->route('privacy_cookie_consent_reviews.index')->with('success', 'Cookie review created successfully.');
    }

    public function edit(PrivacyCookieConsentReviews $record): View
    {
        $this->authorizeOwner($record);

        return view('privacy-cookie-consent-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyCookieConsentReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_cookie_consent_reviews.index')->with('success', 'Cookie review updated successfully.');
    }

    public function destroy(PrivacyCookieConsentReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_cookie_consent_reviews.index')->with('success', 'Cookie review deleted successfully.');
    }

    private function authorizeOwner(PrivacyCookieConsentReviews $record): void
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
