<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeCompetencyDemonstrationReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerPracticeCompetencyDemonstrationReviewController extends Controller
{
    public function index()
    {
        $records = LearnerPracticeCompetencyDemonstrationReview::latest()->paginate(15);
        return view('modules.learner_practice_competency_demonstration_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_practice_competency_demonstration_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerPracticeCompetencyDemonstrationReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-practice-competency-demonstration-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeCompetencyDemonstrationReview $record)
    {
        return view('modules.learner_practice_competency_demonstration_reviews.show', compact('record'));
    }
}
