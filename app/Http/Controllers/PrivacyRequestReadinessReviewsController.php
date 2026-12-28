<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestReadinessReviews;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PrivacyRequestReadinessReviewsController extends Controller
{
    public function index(): View
    {
        $records = PrivacyRequestReadinessReviews::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('privacy-request-readiness-reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('privacy-request-readiness-reviews.form', ['record' => new PrivacyRequestReadinessReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        PrivacyRequestReadinessReviews::create($data);

        return redirect()->route('privacy_request_readiness_reviews.index')->with('success', 'Readiness review created successfully.');
    }

    public function edit(PrivacyRequestReadinessReviews $record): View
    {
        $this->authorizeOwner($record);
        return view('privacy-request-readiness-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestReadinessReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('privacy_request_readiness_reviews.index')->with('success', 'Readiness review updated successfully.');
    }

    public function destroy(PrivacyRequestReadinessReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy_request_readiness_reviews.index')->with('success', 'Readiness review deleted successfully.');
    }

    private function authorizeOwner(PrivacyRequestReadinessReviews $record): void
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
