<?php

namespace App\Http\Controllers;

use App\Models\CourseKnowledgeRetentionReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseKnowledgeRetentionReviewsController extends Controller
{
    public function index()
    {
        $records = CourseKnowledgeRetentionReviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.course_knowledge_retention_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_knowledge_retention_reviews.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        CourseKnowledgeRetentionReviews::create($data);

        return redirect()->route('sv.p540.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseKnowledgeRetentionReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.course_knowledge_retention_reviews.show', compact('record'));
    }

    public function edit(CourseKnowledgeRetentionReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.course_knowledge_retention_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseKnowledgeRetentionReviews $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p540.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseKnowledgeRetentionReviews $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p540.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(CourseKnowledgeRetentionReviews $record): void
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
