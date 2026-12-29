<?php

namespace App\Http\Controllers;

use App\Models\LearnerKnowledgeApplicationReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerKnowledgeApplicationReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerKnowledgeApplicationReviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_knowledge_application_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_knowledge_application_reviews.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        LearnerKnowledgeApplicationReviews::create($data);

        return redirect()->route('sv.p536.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerKnowledgeApplicationReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_knowledge_application_reviews.show', compact('record'));
    }

    public function edit(LearnerKnowledgeApplicationReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_knowledge_application_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerKnowledgeApplicationReviews $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p536.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerKnowledgeApplicationReviews $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p536.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearnerKnowledgeApplicationReviews $record): void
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
