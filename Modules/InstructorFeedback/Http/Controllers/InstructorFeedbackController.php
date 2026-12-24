<?php

namespace Modules\InstructorFeedback\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\SessionFeedback\Models\SessionFeedback;

class InstructorFeedbackController extends Controller
{
    public function index(Request $request)
    {
        $instructorId = $request->user()->id;

        $summary = SessionFeedback::query()
            ->where('instructor_id', $instructorId)
            ->selectRaw('COUNT(*) as total_reviews, AVG(rating) as average_rating')
            ->first();

        $distribution = SessionFeedback::query()
            ->where('instructor_id', $instructorId)
            ->select('rating', DB::raw('COUNT(*) as total'))
            ->groupBy('rating')->pluck('total', 'rating');

        $reviews = SessionFeedback::query()
            ->where('instructor_id', $instructorId)
            ->latest()->paginate(20);

        return view('instructor-feedback::index', compact('summary', 'distribution', 'reviews'));
    }

    public function publicReviews(int $instructorId)
    {
        $reviews = SessionFeedback::query()
            ->where('instructor_id', $instructorId)
            ->where('is_public', true)
            ->latest()->paginate(10);

        $summary = SessionFeedback::query()
            ->where('instructor_id', $instructorId)
            ->where('is_public', true)
            ->selectRaw('COUNT(*) as total_reviews, AVG(rating) as average_rating')
            ->first();

        return view('instructor-feedback::public', compact('reviews', 'summary', 'instructorId'));
    }
}
