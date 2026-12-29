<?php

namespace App\Http\Controllers;

use App\Models\Coursemodulepracticalreadinessreviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CoursemodulepracticalreadinessreviewsController extends Controller
{
    public function index()
    {
        $records = Coursemodulepracticalreadinessreviews::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('modules/course_module_practical_readiness_reviews.index', compact('records'));
    }

    public function create()
    {
        return view('modules/course_module_practical_readiness_reviews.create');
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

        $record = Coursemodulepracticalreadinessreviews::create($data);

        return redirect()->route('sv.p740.index')->with('success', 'Record created successfully.');
    }

    public function show(Coursemodulepracticalreadinessreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_module_practical_readiness_reviews.show', compact('record'));
    }

    public function edit(Coursemodulepracticalreadinessreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        return view('modules/course_module_practical_readiness_reviews.edit', compact('record'));
    }

    public function update(Request $request, Coursemodulepracticalreadinessreviews $record)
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

        return redirect()->route('sv.p740.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Coursemodulepracticalreadinessreviews $record)
    {
        abort_unless($record->user_id === Auth::id(), 403);
        $record->delete();

        return redirect()->route('sv.p740.index')->with('success', 'Record deleted successfully.');
    }
}
