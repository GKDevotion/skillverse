<?php

namespace Modules\ContentFeedbackAdmin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\ContentFeedback\Models\ContentFeedbackComment;
use Modules\ContentFeedback\Models\ContentFeedbackVote;

class ContentFeedbackAdminController extends Controller
{
    public function index(Request $request)
    {
        $comments = ContentFeedbackComment::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest()->paginate(25)->withQueryString();

        $votes = ContentFeedbackVote::query()
            ->selectRaw('content_type, content_id, COUNT(*) as total_votes, SUM(was_helpful = 1) as helpful_votes')
            ->groupBy('content_type', 'content_id')
            ->orderByDesc('total_votes')
            ->limit(20)->get();

        return view('contentfeedbackadmin::index', compact('comments', 'votes'));
    }

    public function update(Request $request, ContentFeedbackComment $feedbackComment)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'reviewing', 'resolved', 'dismissed'])],
        ]);

        $feedbackComment->update(['status' => $data['status']]);

        return redirect()->route('admin.content-feedback.index')->with('success', 'Feedback status updated.');
    }
}
