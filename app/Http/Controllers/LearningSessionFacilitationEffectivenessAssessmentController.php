<?php

namespace App\Http\Controllers;

use App\Models\LearningSessionFacilitationEffectivenessAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningSessionFacilitationEffectivenessAssessmentController extends Controller
{
    public function index()
    {
        $records = LearningSessionFacilitationEffectivenessAssessment::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learning_session_facilitation_effectiveness_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learning_session_facilitation_effectiveness_assessments.form', ['record' => new LearningSessionFacilitationEffectivenessAssessment()]);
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
        LearningSessionFacilitationEffectivenessAssessment::create($data);

        return redirect()->route('sv.p685.index')
            ->with('success', 'Record created successfully.');
    }

    public function show(LearningSessionFacilitationEffectivenessAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_session_facilitation_effectiveness_assessments.show', compact('record'));
    }

    public function edit(LearningSessionFacilitationEffectivenessAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);

        return view('modules.learning_session_facilitation_effectiveness_assessments.form', compact('record'));
    }

    public function update(Request $request, LearningSessionFacilitationEffectivenessAssessment $record)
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

        return redirect()->route('sv.p685.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningSessionFacilitationEffectivenessAssessment $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p685.index')
            ->with('success', 'Record deleted successfully.');
    }
}
