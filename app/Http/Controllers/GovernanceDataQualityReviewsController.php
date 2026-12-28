<?php

namespace App\Http\Controllers;

use App\Models\GovernanceDataQualityReviews;
use Illuminate\Http\Request;

class GovernanceDataQualityReviewsController extends Controller
{
    public function index()
    {
        $records = GovernanceDataQualityReviews::where('user_id', auth()->id())->latest()->paginate(15);

        return view('modules.governance-data-quality-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-data-quality-reviews.form', ['record' => new GovernanceDataQualityReviews()]);
    }

    public function store(Request $request)
    {
        GovernanceDataQualityReviews::create($this->validated($request) + ['user_id' => auth()->id()]);

        return redirect()->route('governance-data-quality-reviews.index')->with('success', 'Data quality review created successfully.');
    }

    public function edit(GovernanceDataQualityReviews $record)
    {
        $this->authorizeOwner($record);

        return view('modules.governance-data-quality-reviews.form', compact('record'));
    }

    public function update(Request $request, GovernanceDataQualityReviews $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('governance-data-quality-reviews.index')->with('success', 'Data quality review updated successfully.');
    }

    public function destroy(GovernanceDataQualityReviews $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('governance-data-quality-reviews.index')->with('success', 'Data quality review deleted successfully.');
    }

    private function authorizeOwner(GovernanceDataQualityReviews $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_review,approved,rejected,closed'],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'due_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:5000'],
            'resolution' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
