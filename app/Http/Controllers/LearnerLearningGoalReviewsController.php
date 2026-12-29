<?php

namespace App\Http\Controllers;

use App\Models\LearnerLearningGoalReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerLearningGoalReviewsController extends Controller
{
    public function index()
    {
        $records = LearnerLearningGoalReviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.learner_learning_goal_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.learner_learning_goal_reviews.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        LearnerLearningGoalReviews::create($data);

        return redirect()->route('sv.p545.index')->with('success', 'Record created successfully.');
    }

    public function show(LearnerLearningGoalReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_learning_goal_reviews.show', compact('record'));
    }

    public function edit(LearnerLearningGoalReviews $record)
    {
        $this->authorizeOwner($record);
        return view('modules.learner_learning_goal_reviews.edit', compact('record'));
    }

    public function update(Request $request, LearnerLearningGoalReviews $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p545.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(LearnerLearningGoalReviews $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p545.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(LearnerLearningGoalReviews $record): void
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
