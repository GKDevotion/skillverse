<?php
namespace App\Http\Controllers;

use App\Models\PrivacyRequestPartialResponseReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestPartialResponseReviewController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestPartialResponseReview::where('user_id', auth()->id())->latest()->paginate(15);
        return view('privacy-request-partial-response-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-partial-response-reviews.form', ['record' => new PrivacyRequestPartialResponseReview()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestPartialResponseReview::create($data);
        return redirect()->route('privacy.request.partial.response.reviews.show', $record)->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestPartialResponseReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-partial-response-reviews.show', compact('record'));
    }

    public function edit(PrivacyRequestPartialResponseReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-partial-response-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestPartialResponseReview $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('privacy.request.partial.response.reviews.show', $record)->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestPartialResponseReview $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('privacy.request.partial.response.reviews.index')->with('success', 'Record deleted successfully.');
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

    private function authorizeOwner(PrivacyRequestPartialResponseReview $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
