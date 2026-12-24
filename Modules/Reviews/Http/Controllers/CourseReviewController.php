<?php

namespace Modules\Reviews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Reviews\Models\CourseReview;

class CourseReviewController extends Controller
{
    public function index(int $courseId)
    {
        $reviews = CourseReview::where('course_id', $courseId)
            ->where('status', 'approved')
            ->with('user:id,name')->latest()->paginate(15);

        $average = CourseReview::where('course_id', $courseId)
            ->where('status', 'approved')->avg('rating');

        return view('reviews::index', compact('reviews', 'courseId', 'average'));
    }

    public function store(Request $request, int $courseId)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'title' => ['nullable', 'string', 'max:191'],
            'review' => ['nullable', 'string', 'max:5000'],
        ]);

        CourseReview::updateOrCreate(
            ['user_id' => $request->user()->id, 'course_id' => $courseId],
            [...$data, 'status' => 'pending', 'is_verified_enrolment' => false, 'moderated_by' => null, 'moderated_at' => null]
        );

        return back()->with('success', 'Your review was submitted and is awaiting moderation.');
    }
}
