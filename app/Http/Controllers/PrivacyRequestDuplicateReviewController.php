<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestDuplicateReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestDuplicateReviewController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestDuplicateReview::where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('privacy-request-duplicate-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-duplicate-reviews.form', ['record' => new PrivacyRequestDuplicateReview()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestDuplicateReview::create($data);

        return redirect()->route('privacy.request.duplicate.reviews.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestDuplicateReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-duplicate-reviews.show', compact('record'));
    }

    public function edit(PrivacyRequestDuplicateReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-duplicate-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestDuplicateReview $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request, $record));

        return redirect()->route('privacy.request.duplicate.reviews.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestDuplicateReview $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.duplicate.reviews.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request, ?PrivacyRequestDuplicateReview $record = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestDuplicateReview $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
