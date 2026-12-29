<?php

namespace App\Http\Controllers;

use App\Models\CourseContentAccuracyReview;
use Illuminate\Http\Request;

class CourseContentAccuracyReviewController extends Controller
{
    public function index()
    {
        $records = CourseContentAccuracyReview::ownedBy(auth()->id())->latest()->paginate(15);

        return view('modules.course_content_accuracy_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_content_accuracy_reviews.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        CourseContentAccuracyReview::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('sv.p533.index')
            ->with('success', 'Record created successfully.');
    }

    public function edit(CourseContentAccuracyReview $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);

        return view('modules.course_content_accuracy_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseContentAccuracyReview $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:pending,in_progress,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $record->update($data);

        return redirect()->route('sv.p533.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseContentAccuracyReview $record)
    {
        abort_unless($record->user_id === auth()->id(), 403);

        $record->delete();

        return redirect()->route('sv.p533.index')
            ->with('success', 'Record deleted successfully.');
    }
}
