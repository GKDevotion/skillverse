<?php

namespace App\Http\Controllers;

use App\Models\Learnerselfdirectedlearninghabitreviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearnerselfdirectedlearninghabitreviewsController extends Controller
{
    public function index()
    {
        $records = Learnerselfdirectedlearninghabitreviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules/learner_self_directed_learning_habit_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/learner_self_directed_learning_habit_reviews.create');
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

        $record = Learnerselfdirectedlearninghabitreviews::create($data);

        return redirect()->route('sv.p736.index')->with('success', 'Record created successfully.');
    }

    public function show(Learnerselfdirectedlearninghabitreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_self_directed_learning_habit_reviews.show', compact('record'));
    }

    public function edit(Learnerselfdirectedlearninghabitreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/learner_self_directed_learning_habit_reviews.edit', compact('record'));
    }

    public function update(Request $request, Learnerselfdirectedlearninghabitreviews $record)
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

        return redirect()->route('sv.p736.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Learnerselfdirectedlearninghabitreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p736.index')->with('success', 'Record deleted successfully.');
    }
}
