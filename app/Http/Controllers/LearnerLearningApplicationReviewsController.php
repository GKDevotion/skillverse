<?php
namespace App\Http\Controllers;
use App\Models\LearnerLearningApplicationReviews;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LearnerLearningApplicationReviewsController extends Controller
{
    public function index(Request $request): View
    {
        $records = LearnerLearningApplicationReviews::where('user_id', $request->user()->id)->latest()->paginate(15)->withQueryString();
        return view('modules.learner_learning_application_reviews.index', compact('records'));
    }
    public function create(): View
    {
        return view('modules.learner_learning_application_reviews.form', ['record' => new LearnerLearningApplicationReviews()]);
    }
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:180'],
            'reference' => ['nullable','string','max:100'],
            'status' => ['required','in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable','date'],
            'notes' => ['nullable','string','max:10000'],
        ]);
        $request->user()->learner_learning_application_reviews()->create($data);
        return redirect()->route('sv.p616.index')->with('success','Record created successfully.');
    }
    public function show(Request $request, LearnerLearningApplicationReviews $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_learning_application_reviews.show', compact('record'));
    }
    public function edit(Request $request, LearnerLearningApplicationReviews $record): View
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        return view('modules.learner_learning_application_reviews.form', compact('record'));
    }
    public function update(Request $request, LearnerLearningApplicationReviews $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->update($request->validate([
            'title' => ['required','string','max:180'],
            'reference' => ['nullable','string','max:100'],
            'status' => ['required','in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable','date'],
            'notes' => ['nullable','string','max:10000'],
        ]));
        return redirect()->route('sv.p616.index')->with('success','Record updated successfully.');
    }
    public function destroy(Request $request, LearnerLearningApplicationReviews $record): RedirectResponse
    {
        abort_unless($record->user_id === $request->user()->id, 403);
        $record->delete();
        return redirect()->route('sv.p616.index')->with('success','Record deleted successfully.');
    }
}
