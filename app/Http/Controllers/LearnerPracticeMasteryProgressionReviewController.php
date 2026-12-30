<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeMasteryProgressionReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerPracticeMasteryProgressionReviewController extends Controller
{
    public function index()
    {
        $records = LearnerPracticeMasteryProgressionReview::latest()->paginate(15);
        return view('modules.learner_practice_mastery_progression_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_practice_mastery_progression_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearnerPracticeMasteryProgressionReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learner-practice-mastery-progression-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeMasteryProgressionReview $record)
    {
        return view('modules.learner_practice_mastery_progression_reviews.show', compact('record'));
    }
}
