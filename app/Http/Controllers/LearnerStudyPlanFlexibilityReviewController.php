<?php

namespace App\Http\Controllers;

use App\Models\LearnerStudyPlanFlexibilityReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerStudyPlanFlexibilityReviewController extends Controller
{
    public function index()
    {
        $records = LearnerStudyPlanFlexibilityReview::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_study_plan_flexibility_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_study_plan_flexibility_reviews.form', ['record' => new LearnerStudyPlanFlexibilityReview()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $data['user_id'] = Auth::id();
        LearnerStudyPlanFlexibilityReview::create($data);

        return redirect()->route('sv.p684.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerStudyPlanFlexibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learner_study_plan_flexibility_reviews.show', compact('record'));
    }

    public function edit(LearnerStudyPlanFlexibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learner_study_plan_flexibility_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerStudyPlanFlexibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $record->update($data);

        return redirect()->route('sv.p684.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerStudyPlanFlexibilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p684.index')
            ->with('success', 'Record deleted successfully.');
    }
}
