<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructionalDeliveryConsistencyAssessments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseInstructionalDeliveryConsistencyAssessmentsController extends Controller
{
    public function index(): View
    {
        $records = CourseInstructionalDeliveryConsistencyAssessments::query()->with('user')->latest()->paginate(15);
        return view('modules.course_instructional_delivery_consistency_assessments.index', compact('records'));
    }

    public function create(): View
    {
        return view('modules.course_instructional_delivery_consistency_assessments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        $validated['user_id'] = $request->user()->id;
        CourseInstructionalDeliveryConsistencyAssessments::create($validated);

        return redirect()->route('course-instructional-delivery-consistency-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructionalDeliveryConsistencyAssessments $record): View
    {
        return view('modules.course_instructional_delivery_consistency_assessments.show', compact('record'));
    }
}
