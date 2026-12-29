<?php

namespace App\Http\Controllers;

use App\Models\Learningactivityknowledgereinforcementassessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningactivityknowledgereinforcementassessmentsController extends Controller
{
    public function index()
    {
        $records = Learningactivityknowledgereinforcementassessments::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules/learning_activity_knowledge_reinforcement_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learning_activity_knowledge_reinforcement_assessments.create');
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

        $record = Learningactivityknowledgereinforcementassessments::create($data);

        return redirect()->route('sv.p742.index')->with('success', 'Record created successfully.');
    }

    public function show(Learningactivityknowledgereinforcementassessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_activity_knowledge_reinforcement_assessments.show', compact('record'));
    }

    public function edit(Learningactivityknowledgereinforcementassessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_activity_knowledge_reinforcement_assessments.edit', compact('record'));
    }

    public function update(Request $request, Learningactivityknowledgereinforcementassessments $record)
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

        return redirect()->route('sv.p742.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Learningactivityknowledgereinforcementassessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p742.index')->with('success', 'Record deleted successfully.');
    }
}
