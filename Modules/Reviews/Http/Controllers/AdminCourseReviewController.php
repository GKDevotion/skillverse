<?php

namespace Modules\Reviews\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Reviews\Models\CourseReview;

class AdminCourseReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        abort_unless(in_array($status, ['pending', 'approved', 'rejected', 'all'], true), 422);
        $query = CourseReview::with('user:id,name')->latest();
        if ($status !== 'all') $query->where('status', $status);
        $reviews = $query->paginate(20)->withQueryString();

        return view('reviews::admin.index', compact('reviews', 'status'));
    }

    public function update(Request $request, CourseReview $courseReview)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'rejected', 'pending'])]]);
        $courseReview->update([
            'status' => $data['status'],
            'moderated_by' => $request->user()->id,
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Review moderation saved.');
    }
}
