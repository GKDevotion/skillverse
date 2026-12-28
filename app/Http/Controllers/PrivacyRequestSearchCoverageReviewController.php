<?php
namespace App\Http\Controllers;

use App\Models\PrivacyRequestSearchCoverageReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestSearchCoverageReviewController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestSearchCoverageReview::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-search-coverage-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-search-coverage-reviews.form', ['record' => new PrivacyRequestSearchCoverageReview()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestSearchCoverageReview::create($data);
        return redirect()->route('privacy.request.search.coverage.reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestSearchCoverageReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-search-coverage-reviews.show', compact('record'));
    }

    public function edit(PrivacyRequestSearchCoverageReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-search-coverage-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestSearchCoverageReview $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.search.coverage.reviews.show', $record)->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestSearchCoverageReview $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.search.coverage.reviews.index')->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestSearchCoverageReview $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
