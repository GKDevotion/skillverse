<?php

namespace App\Http\Controllers;

use App\Models\CourseDescriptionQualityReview;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseDescriptionQualityReviewController extends Controller
{
    public function index(Request $request): View
    {
        $records = CourseDescriptionQualityReview::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('skillverse.course_description_quality_reviews.index', compact('records'));
    }

    public function create(): View
    {
        return view('skillverse.course_description_quality_reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        CourseDescriptionQualityReview::create($data);

        return redirect()->route('course_description_quality_reviews.index')->with('success', 'Record created successfully.');
    }

    public function edit(Request $request, CourseDescriptionQualityReview $record): View
    {
        $this->authorizeOwner($request, $record);

        return view('skillverse.course_description_quality_reviews.edit', compact('record'));
    }

    public function update(Request $request, CourseDescriptionQualityReview $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->update($this->validated($request));

        return redirect()->route('course_description_quality_reviews.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(Request $request, CourseDescriptionQualityReview $record): RedirectResponse
    {
        $this->authorizeOwner($request, $record);
        $record->delete();

        return redirect()->route('course_description_quality_reviews.index')->with('success', 'Record moved to trash.');
    }

    private function authorizeOwner(Request $request, CourseDescriptionQualityReview $record): void
    {
        abort_unless((int) $record->user_id === (int) $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:open,in_review,approved,rejected,completed,on_hold'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
    }
}
