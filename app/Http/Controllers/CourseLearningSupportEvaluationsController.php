<?php

namespace App\Http\Controllers;

use App\Models\CourseLearningSupportEvaluations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseLearningSupportEvaluationsController extends Controller
{
    public function index()
    {
        $records = CourseLearningSupportEvaluations::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules.course_learning_support_evaluations.index', compact('records'));
    }

    public function create()
    {
        return view('modules.course_learning_support_evaluations.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();
        CourseLearningSupportEvaluations::create($data);

        return redirect()->route('sv.p543.index')->with('success', 'Record created successfully.');
    }

    public function show(CourseLearningSupportEvaluations $record)
    {
        $this->authorizeOwner($record);
        return view('modules.course_learning_support_evaluations.show', compact('record'));
    }

    public function edit(CourseLearningSupportEvaluations $record)
    {
        $this->authorizeOwner($record);
        return view('modules.course_learning_support_evaluations.edit', compact('record'));
    }

    public function update(Request $request, CourseLearningSupportEvaluations $record)
    {
        $this->authorizeOwner($record);
        $record->update($this->validated($request));

        return redirect()->route('sv.p543.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(CourseLearningSupportEvaluations $record)
    {
        $this->authorizeOwner($record);
        $record->delete();

        return redirect()->route('sv.p543.index')->with('success', 'Record deleted successfully.');
    }

    private function authorizeOwner(CourseLearningSupportEvaluations $record): void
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
