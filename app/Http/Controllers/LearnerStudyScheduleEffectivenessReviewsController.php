<?php

namespace App\Http\Controllers;

use App\Models\LearnerStudyScheduleEffectivenessReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerStudyScheduleEffectivenessReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerStudyScheduleEffectivenessReviews::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_study_schedule_effectiveness_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.learner_study_schedule_effectiveness_reviews.form', ['record' => new LearnerStudyScheduleEffectivenessReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        LearnerStudyScheduleEffectivenessReviews::create($data);

        return redirect()->route('sv.p664.index')->with('success', 'Record created successfully.');
    }

    public function edit(LearnerStudyScheduleEffectivenessReviews $record): View
    {
        $this->authorizeOwner($record);
        return view('modules.learner_study_schedule_effectiveness_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerStudyScheduleEffectivenessReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p664.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerStudyScheduleEffectivenessReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p664.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearnerStudyScheduleEffectivenessReviews $record): void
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
