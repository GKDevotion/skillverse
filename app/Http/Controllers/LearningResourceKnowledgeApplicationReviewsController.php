<?php

namespace App\Http\Controllers;

use App\Models\LearningResourceKnowledgeApplicationReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningResourceKnowledgeApplicationReviewsController extends Controller
{
    public function index()
    {
        $records = LearningResourceKnowledgeApplicationReviews::where('user_id', Auth::id())->latest()->paginate(15);
        return view('modules/learning_resource_knowledge_application_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learning_resource_knowledge_application_reviews.create');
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
        LearningResourceKnowledgeApplicationReviews::create($data);

        return redirect()->route('sv.p758.index')->with('success', 'Record created successfully.');
    }

    public function show(LearningResourceKnowledgeApplicationReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_resource_knowledge_application_reviews.show', compact('record'));
    }

    public function edit(LearningResourceKnowledgeApplicationReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learning_resource_knowledge_application_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearningResourceKnowledgeApplicationReviews $record)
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

        return redirect()->route('sv.p758.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearningResourceKnowledgeApplicationReviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p758.index')->with('success', 'Record deleted successfully.');
    }
}
