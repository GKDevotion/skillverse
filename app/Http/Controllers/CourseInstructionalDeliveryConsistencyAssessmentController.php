<?php

namespace App\Http\Controllers;

use App\Models\CourseInstructionalDeliveryConsistencyAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseInstructionalDeliveryConsistencyAssessmentController extends Controller
{
    public function index()
    {
        $records = CourseInstructionalDeliveryConsistencyAssessment::latest()->paginate(15);
        return view('modules.course_instructional_delivery_consistency_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_instructional_delivery_consistency_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
        ]);

        CourseInstructionalDeliveryConsistencyAssessment::create($validated + [
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()->route('course-instructional-delivery-consistency-assessments.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(CourseInstructionalDeliveryConsistencyAssessment $record)
    {
        return view('modules.course_instructional_delivery_consistency_assessments.show', compact('record'));
    }
}
