<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityConceptMasteryAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningActivityConceptMasteryAssessmentsController extends Controller
{
    public function index()
    {
        $records = LearningActivityConceptMasteryAssessments::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learning_activity_concept_mastery_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learning_activity_concept_mastery_assessments.create');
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
        LearningActivityConceptMasteryAssessments::create($data);

        return redirect()->route('sv.p762.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityConceptMasteryAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_activity_concept_mastery_assessments.show', compact('record'));
    }

    public function edit(LearningActivityConceptMasteryAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_activity_concept_mastery_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearningActivityConceptMasteryAssessments $record)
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

        return redirect()->route('sv.p762.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningActivityConceptMasteryAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p762.index')->with('success', 'Record deleted successfully.');
    }
}
