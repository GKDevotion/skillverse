<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestClosureEvidenceReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestClosureEvidenceReviewController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestClosureEvidenceReview::where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('privacy-request-closure-evidence-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-closure-evidence-reviews.form', ['record' => new PrivacyRequestClosureEvidenceReview()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestClosureEvidenceReview::create($data);

        return redirect()->route('privacy.request.closure.evidence.reviews.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestClosureEvidenceReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-closure-evidence-reviews.show', compact('record'));
    }

    public function edit(PrivacyRequestClosureEvidenceReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-closure-evidence-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestClosureEvidenceReview $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request, $record));

        return redirect()->route('privacy.request.closure.evidence.reviews.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestClosureEvidenceReview $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.closure.evidence.reviews.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request, ?PrivacyRequestClosureEvidenceReview $record = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestClosureEvidenceReview $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
