<?php

namespace Modules\ContentFeedback\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\ContentFeedback\Models\ContentFeedbackComment;
use Modules\ContentFeedback\Models\ContentFeedbackVote;

class ContentFeedbackController extends Controller
{
    private const TYPES = ['article', 'course', 'resource', 'event'];

    public function vote(Request $request)
    {
        $data = $request->validate([
            'content_type' => ['required', Rule::in(self::TYPES)],
            'content_id' => ['required', 'integer', 'min:1'],
            'was_helpful' => ['required', 'boolean'],
        ]);

        if (!$request->user()) {
            return response()->json(['message' => 'Please sign in to submit feedback.'], 401);
        }

        ContentFeedbackVote::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'content_type' => $data['content_type'],
                'content_id' => $data['content_id'],
            ],
            ['was_helpful' => (bool) $data['was_helpful'], 'visitor_hash' => null]
        );

        return response()->json(['message' => 'Thank you for your feedback.']);
    }

    public function comment(Request $request)
    {
        $data = $request->validate([
            'content_type' => ['required', Rule::in(self::TYPES)],
            'content_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::in(['outdated', 'incorrect', 'unclear', 'technical_issue', 'other'])],
            'comment' => ['nullable', 'string', 'max:1500'],
        ]);

        ContentFeedbackComment::create([
            'user_id' => $request->user()?->id,
            'content_type' => $data['content_type'],
            'content_id' => $data['content_id'],
            'reason' => $data['reason'],
            'comment' => $data['comment'] ?? null,
        ]);

        return back()->with('success', 'Thank you. Your content feedback has been submitted.');
    }
}
