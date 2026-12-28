<?php

namespace App\Http\Controllers;

use App\Models\PrivacyRequestPolicyMappingReview;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivacyRequestPolicyMappingReviewController extends Controller
{
    public function index()
    {
        $records = PrivacyRequestPolicyMappingReview::where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('privacy-request-policy-mapping-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('privacy-request-policy-mapping-reviews.form', ['record' => new PrivacyRequestPolicyMappingReview()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        $record = PrivacyRequestPolicyMappingReview::create($data);

        return redirect()->route('privacy.request.policy.mapping.reviews.show', $record)
            ->with('success', 'Record created successfully.');
    }

    public function show(PrivacyRequestPolicyMappingReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-policy-mapping-reviews.show', compact('record'));
    }

    public function edit(PrivacyRequestPolicyMappingReview $record)
    {
        $this->authorizeOwner($record);
        return view('privacy-request-policy-mapping-reviews.form', compact('record'));
    }

    public function update(Request $request, PrivacyRequestPolicyMappingReview $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request, $record));

        return redirect()->route('privacy.request.policy.mapping.reviews.show', $record)
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(PrivacyRequestPolicyMappingReview $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('privacy.request.policy.mapping.reviews.index')
            ->with('success', 'Record deleted successfully.');
    }

    private function validated(Request $request, ?PrivacyRequestPolicyMappingReview $record = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', Rule::in(['draft', 'in_progress', 'completed', 'on_hold'])],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function authorizeOwner(PrivacyRequestPolicyMappingReview $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 404);
    }
}
