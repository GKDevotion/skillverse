<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructionalContentSequencingEffectivenessReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseInstructionalContentSequencingEffectivenessReviewsController extends Controller
{
    public function index(): View
    {
        $records = CourseInstructionalContentSequencingEffectivenessReviews::query()->with('user')->latest()->paginate(15);

        return view('modules.course_instructional_content_sequencing_effectiveness_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_instructional_content_sequencing_effectiveness_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseInstructionalContentSequencingEffectivenessReviews::create($validated);

        return redirect()->route('course-instructional-content-sequencing-effectiveness-reviews.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructionalContentSequencingEffectivenessReviews $record): View
    {
        return view('modules.course_instructional_content_sequencing_effectiveness_reviews.show', compact('record'));
    }
}
