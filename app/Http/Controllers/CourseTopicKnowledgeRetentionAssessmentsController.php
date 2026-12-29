<?php

namespace App\Http\Controllers;

use App\Models\CourseTopicKnowledgeRetentionAssessments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseTopicKnowledgeRetentionAssessmentsController extends Controller
{
    public function index()
    {
        $records = CourseTopicKnowledgeRetentionAssessments::query()->where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules.course_topic_knowledge_retention_assessments.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_topic_knowledge_retention_assessments.create');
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

        CourseTopicKnowledgeRetentionAssessments::create($validated + ['user_id' => Auth::id()]);
        return redirect()->route('sv.p720.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseTopicKnowledgeRetentionAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_topic_knowledge_retention_assessments.show', compact('record'));
    }

    public function edit(CourseTopicKnowledgeRetentionAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules.course_topic_knowledge_retention_assessments.edit', compact('record'));
    }

    public function update(Request $request, CourseTopicKnowledgeRetentionAssessments $record)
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
        return redirect()->route('sv.p720.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseTopicKnowledgeRetentionAssessments $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();
        return redirect()->route('sv.p720.index')->with('success', 'Record moved to trash.');
    }
}
