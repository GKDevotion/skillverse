<?php
namespace App\Http\Controllers;

use App\Models\CourseInstructionalContentClarityReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseInstructionalContentClarityReviewsController extends Controller {
    public function index(): View {
        $records = CourseInstructionalContentClarityReviews::latest()->paginate(15);
        return view('modules.course_instructional_content_clarity_reviews.index', compact('records'));
    }

    public function create(): View {
        return view('modules.course_instructional_content_clarity_reviews.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        CourseInstructionalContentClarityReviews::create($validated);

        return redirect()->route('course-instructional-content-clarity-reviews.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructionalContentClarityReviews $record): View {
        return view('modules.course_instructional_content_clarity_reviews.show', compact('record'));
    }

    public function edit(CourseInstructionalContentClarityReviews $record): View {
        return view('modules.course_instructional_content_clarity_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseInstructionalContentClarityReviews $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('course-instructional-content-clarity-reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseInstructionalContentClarityReviews $record): RedirectResponse {
        $record->delete();
        return redirect()->route('course-instructional-content-clarity-reviews.index')->with('success', 'Record deleted successfully.');
    }
}
