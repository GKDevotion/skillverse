<?php

namespace App\Http\Controllers;

use App\Models\LearnerPracticeSkillTransferAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerPracticeSkillTransferAssessmentsController extends Controller
{
    public function index()
    {
        $records = LearnerPracticeSkillTransferAssessments::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.learner_practice_skill_transfer_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_practice_skill_transfer_assessments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        LearnerPracticeSkillTransferAssessments::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p729.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerPracticeSkillTransferAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_practice_skill_transfer_assessments.show', compact('record'));
    }

    public function edit(LearnerPracticeSkillTransferAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.learner_practice_skill_transfer_assessments.edit', compact('record'));
    }

    public function update(Request $request, LearnerPracticeSkillTransferAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:draft,in_progress,completed,on_hold'],
            'review_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $record->update($validated);
        return redirect()->route('sv.p729.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerPracticeSkillTransferAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p729.index')->with('success', 'Record moved to trash.');
    }
}
