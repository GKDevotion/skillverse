<?php

namespace App\Http\Controllers;

use App\Models\LearnerStudyPlanSustainabilityReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerStudyPlanSustainabilityReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerStudyPlanSustainabilityReviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_study_plan_sustainability_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_study_plan_sustainability_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        LearnerStudyPlanSustainabilityReviews::create($validated + ['user_id' => Auth::id()]);

        return redirect()->route('sv.p704.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerStudyPlanSustainabilityReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_study_plan_sustainability_reviews.show', compact('record'));
    }

    public function edit(LearnerStudyPlanSustainabilityReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_study_plan_sustainability_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerStudyPlanSustainabilityReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $record->update($validated);

        return redirect()->route('sv.p704.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerStudyPlanSustainabilityReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p704.index')->with('success', 'Record moved to trash.');
    }
}
