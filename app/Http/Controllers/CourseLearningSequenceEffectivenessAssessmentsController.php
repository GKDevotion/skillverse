<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningSequenceEffectivenessAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseLearningSequenceEffectivenessAssessmentsController extends Controller
{
    public function index()
    {
        $records = CourseLearningSequenceEffectivenessAssessments::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/course_learning_sequence_effectiveness_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules/course_learning_sequence_effectiveness_assessments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
        $data['user_id'] = Auth::id();
        CourseLearningSequenceEffectivenessAssessments::create($data);

        return redirect()->route('sv.p757.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseLearningSequenceEffectivenessAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_learning_sequence_effectiveness_assessments.show', compact('record'));
    }

    public function edit(CourseLearningSequenceEffectivenessAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_learning_sequence_effectiveness_assessments.edit', compact('record'));
    }

    public function update(Request $request, CourseLearningSequenceEffectivenessAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
        $record->update($data);

        return redirect()->route('sv.p757.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseLearningSequenceEffectivenessAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p757.index')->with('success', 'Record deleted successfully.');
    }
}
