<?php

namespace App\Http\Controllers;

use App\Models\GovernanceVendorReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GovernanceVendorReviewsController extends Controller
{
    public function index()
    {
        $records = GovernanceVendorReviews::where('user_id', auth()->id())->latest()->paginate(15);
        return view('modules.governance-vendor-reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.governance-vendor-reviews.form', ['record' => new GovernanceVendorReviews()]);
    }

    public function store(Request $request)
    {
        GovernanceVendorReviews::create($this->validated($request) + ['user_id' => auth()->id()]);
        return redirect()->route('governance-vendor-reviews.index')->with('success', 'Vendor review created successfully.');
    }

    public function edit(GovernanceVendorReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.governance-vendor-reviews.form', compact('record'));
    }

    public function update(Request $request, GovernanceVendorReviews $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));
        return redirect()->route('governance-vendor-reviews.index')->with('success', 'Vendor review updated successfully.');
    }

    public function destroy(GovernanceVendorReviews $record)
    {
        $this->authorizeOwner($record);
        $record->delete();
        return redirect()->route('governance-vendor-reviews.index')->with('success', 'Vendor review deleted successfully.');
    }

    private function authorizeOwner(GovernanceVendorReviews $record): void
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
