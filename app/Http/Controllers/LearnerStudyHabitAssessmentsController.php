<?php

namespace App\Http\Controllers;

use App\Models\LearnerStudyHabitAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerStudyHabitAssessmentsController extends Controller
{
    public function index()
    {
        $records = LearnerStudyHabitAssessments::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_study_habit_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_study_habit_assessments.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        LearnerStudyHabitAssessments::create($data);

        return redirect()->route('sv.p539.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerStudyHabitAssessments $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_study_habit_assessments.show', compact('record'));
    }

    public function edit(LearnerStudyHabitAssessments $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_study_habit_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearnerStudyHabitAssessments $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p539.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerStudyHabitAssessments $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p539.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearnerStudyHabitAssessments $record): void
    {
        abort_unless($record->user_id === Auth::id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
