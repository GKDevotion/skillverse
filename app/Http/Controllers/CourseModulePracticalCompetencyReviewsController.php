<?php
namespace App\Http\Controllers;

use App\Models\CourseModulePracticalCompetencyReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseModulePracticalCompetencyReviewsController extends Controller {
    public function index(): View {
        $records = CourseModulePracticalCompetencyReviews::latest()->paginate(15);
        return view('modules.course_module_practical_competency_reviews.index', compact('records'));
    }

    public function create(): View {
        return view('modules.course_module_practical_competency_reviews.create');
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = $request->user()?->id;
        CourseModulePracticalCompetencyReviews::create($validated);

        return redirect()->route('course-module-practical-competency-reviews.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseModulePracticalCompetencyReviews $record): View {
        return view('modules.course_module_practical_competency_reviews.show', compact('record'));
    }

    public function edit(CourseModulePracticalCompetencyReviews $record): View {
        return view('modules.course_module_practical_competency_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseModulePracticalCompetencyReviews $record): RedirectResponse {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'review_notes' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
        ]);

        $record->update($validated);
        return redirect()->route('course-module-practical-competency-reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseModulePracticalCompetencyReviews $record): RedirectResponse {
        $record->delete();
        return redirect()->route('course-module-practical-competency-reviews.index')->with('success', 'Record deleted successfully.');
    }
}
