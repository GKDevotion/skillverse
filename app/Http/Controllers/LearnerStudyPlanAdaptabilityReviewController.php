<?php

namespace App\Http\Controllers;

use App\Models\LearnerStudyPlanAdaptabilityReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerStudyPlanAdaptabilityReviewController extends Controller
{
    public function index()
    {
        $records = LearnerStudyPlanAdaptabilityReview::where('user_id', Auth::id())
            ->latest()->paginate(15);

        return view('modules.learner_study_plan_adaptability_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_study_plan_adaptability_reviews.form', ['record' => new LearnerStudyPlanAdaptabilityReview()]);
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
        LearnerStudyPlanAdaptabilityReview::create($data);

        return redirect()->route('sv.p674.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerStudyPlanAdaptabilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_study_plan_adaptability_reviews.show', compact('record'));
    }

    public function edit(LearnerStudyPlanAdaptabilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_study_plan_adaptability_reviews.form', compact('record'));
    }

    public function update(Request $request, LearnerStudyPlanAdaptabilityReview $record)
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

        return redirect()->route('sv.p674.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerStudyPlanAdaptabilityReview $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p674.index')->with('success', 'Record deleted successfully.');
    }
}
