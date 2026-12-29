<?php

namespace App\Http\Controllers;

use App\Models\Courselearningoutcomeprogressreviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourselearningoutcomeprogressreviewsController extends Controller
{
    public function index()
    {
        $records = Courselearningoutcomeprogressreviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules/course_learning_outcome_progress_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/course_learning_outcome_progress_reviews.create');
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

        $record = Courselearningoutcomeprogressreviews::create($data);

        return redirect()->route('sv.p743.index')->with('success', 'Record created successfully.');
    }

    public function show(Courselearningoutcomeprogressreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_learning_outcome_progress_reviews.show', compact('record'));
    }

    public function edit(Courselearningoutcomeprogressreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_learning_outcome_progress_reviews.edit', compact('record'));
    }

    public function update(Request $request, Courselearningoutcomeprogressreviews $record)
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

        return redirect()->route('sv.p743.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Courselearningoutcomeprogressreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p743.index')->with('success', 'Record deleted successfully.');
    }
}
