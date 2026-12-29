<?php

namespace App\Http\Controllers;

use App\Models\Learnercollaborativelearningcontributionassessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnercollaborativelearningcontributionassessmentsController extends Controller
{
    public function index()
    {
        $records = Learnercollaborativelearningcontributionassessments::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules/learner_collaborative_learning_contribution_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learner_collaborative_learning_contribution_assessments.create');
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

        $record = Learnercollaborativelearningcontributionassessments::create($data);

        return redirect()->route('sv.p739.index')->with('success', 'Record created successfully.');
    }

    public function show(Learnercollaborativelearningcontributionassessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_collaborative_learning_contribution_assessments.show', compact('record'));
    }

    public function edit(Learnercollaborativelearningcontributionassessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_collaborative_learning_contribution_assessments.edit', compact('record'));
    }

    public function update(Request $request, Learnercollaborativelearningcontributionassessments $record)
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

        return redirect()->route('sv.p739.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Learnercollaborativelearningcontributionassessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p739.index')->with('success', 'Record deleted successfully.');
    }
}
