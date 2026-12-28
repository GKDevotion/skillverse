<?php

namespace App\Http\Controllers;

use App\Models\GovernanceAccessReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceAccessReviewsController extends Controller
{
    public function index()
    {
        $records = GovernanceAccessReviews::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-access-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-access-reviews.form', ['record' => new GovernanceAccessReviews()]);
    }

    public function store(Request $request)
    {
        GovernanceAccessReviews::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-access-reviews.index')->with('success', 'Access review created successfully.');
    }

    public function edit(GovernanceAccessReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-access-reviews.form', compact('record'));
    }

    public function update(Request $request, GovernanceAccessReviews $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-access-reviews.index')->with('success', 'Access review updated successfully.');
    }

    public function destroy(GovernanceAccessReviews $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-access-reviews.index')->with('success', 'Access review deleted successfully.');
    }

    private function authorizeOwner(GovernanceAccessReviews $record): void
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
