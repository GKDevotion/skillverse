<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructionalSequenceCoherenceAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseInstructionalSequenceCoherenceAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseInstructionalSequenceCoherenceAssessments::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('modules.course_instructional_sequence_coherence_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_instructional_sequence_coherence_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseInstructionalSequenceCoherenceAssessments::create($validated);

        return redirect()->route('course-instructional-sequence-coherence-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructionalSequenceCoherenceAssessments $record): View
    {
        return view('modules.course_instructional_sequence_coherence_assessments.show', compact('record'));
    }
}
