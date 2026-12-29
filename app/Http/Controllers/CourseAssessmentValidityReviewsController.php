<?php

namespace App\Http\Controllers;

use App\Models\CourseAssessmentValidityReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseAssessmentValidityReviewsController extends Controller
{
    public function index(): View
    {
        $records = CourseAssessmentValidityReviews::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('modules.course_assessment_validity_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_assessment_validity_reviews.form', ['record' => new CourseAssessmentValidityReviews()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        CourseAssessmentValidityReviews::create($data);

        return redirect()->route('sv.p647.index')->with('success', 'Record created successfully.');
    }

    public function edit(CourseAssessmentValidityReviews $record): View
    {
        $this->authorizeOwner($record);
        return view('modules.course_assessment_validity_reviews.form', compact('record'));
    }

    public function update(Request $request, CourseAssessmentValidityReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p647.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseAssessmentValidityReviews $record): RedirectResponse
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p647.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(CourseAssessmentValidityReviews $record): void
    {
        abort_unless((int) $record->user_id === (int) auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_review,completed,on_hold'],
            'reviewed_on' => ['nullable', 'date'],
            'due_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
