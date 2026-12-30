<?php

namespace App\Http\Controllers;

use App\Models\LearnerAdvancedProblemSolvingApplicationReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearnerAdvancedProblemSolvingApplicationReviewsController extends Controller
{
    public function index(): View
    {
        $records = LearnerAdvancedProblemSolvingApplicationReviews::query()->with('user')->latest()->paginate(15);
        return view('modules.learner_advanced_problem_solving_application_reviews.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.learner_advanced_problem_solving_application_reviews.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable','string','max:180'],
            'description' => ['nullable','string','max:10000'],
        ]);
        $validated['user_id'] = $request->user()->id;
        LearnerAdvancedProblemSolvingApplicationReviews::create($validated);
        return redirect()->route('learner-advanced-problem-solving-application-reviews.index')->with('success','Record created successfully.');
    }
    public function show(LearnerAdvancedProblemSolvingApplicationReviews $record): View
    {
        return view('modules.learner_advanced_problem_solving_application_reviews.show', compact('record'));
    }
}
