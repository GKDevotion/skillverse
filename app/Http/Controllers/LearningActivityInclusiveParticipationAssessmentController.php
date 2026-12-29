<?php

namespace App\Http\Controllers;

use App\Models\LearningActivityInclusiveParticipationAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningActivityInclusiveParticipationAssessmentController extends Controller
{
    public function index()
    {
        $records = LearningActivityInclusiveParticipationAssessment::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learning_activity_inclusive_participation_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_activity_inclusive_participation_assessments.form', ['record' => new LearningActivityInclusiveParticipationAssessment()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $data['user_id'] = Auth::id();
        LearningActivityInclusiveParticipationAssessment::create($data);

        return redirect()->route('sv.p692.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningActivityInclusiveParticipationAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_activity_inclusive_participation_assessments.show', compact('record'));
    }

    public function edit(LearningActivityInclusiveParticipationAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_activity_inclusive_participation_assessments.form', compact('record'));
    }

    public function update(Request $request, LearningActivityInclusiveParticipationAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $record->update($data);

        return redirect()->route('sv.p692.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningActivityInclusiveParticipationAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p692.index')
            ->with('success', 'Record deleted successfully.');
    }
}
