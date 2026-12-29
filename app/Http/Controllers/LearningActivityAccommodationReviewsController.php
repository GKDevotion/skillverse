<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityAccommodationReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningActivityAccommodationReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearningActivityAccommodationReviews::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('modules.learning_activity_accommodation_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learning_activity_accommodation_reviews.form', ['record' => new LearningActivityAccommodationReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        LearningActivityAccommodationReviews::create($data);

        return redirect()->route('sv.p662.index')->with('success', 'Record created successfully.');
    }

    public function edit(LearningActivityAccommodationReviews $record): View
    {
        $this->authorizeOwner($record);
        return view('modules.learning_activity_accommodation_reviews.form', compact('record'));
    }

    public function update(Request $request, LearningActivityAccommodationReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p662.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningActivityAccommodationReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p662.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearningActivityAccommodationReviews $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_review,completed,on_hold'],
            'reviewed_on' => ['nullable', 'date'],
            'due_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
