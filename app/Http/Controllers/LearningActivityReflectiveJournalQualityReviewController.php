<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityReflectiveJournalQualityReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningActivityReflectiveJournalQualityReviewController extends Controller
{
    public function index()
    {
        $records = LearningActivityReflectiveJournalQualityReview::latest()->paginate(15);
        return view('modules.learning_activity_reflective_journal_quality_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_activity_reflective_journal_quality_reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        LearningActivityReflectiveJournalQualityReview::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('learning-activity-reflective-journal-quality-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityReflectiveJournalQualityReview $record)
    {
        return view('modules.learning_activity_reflective_journal_quality_reviews.show', compact('record'));
    }
}
