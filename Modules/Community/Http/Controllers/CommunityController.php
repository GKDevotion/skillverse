<?php

namespace Modules\Community\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Community\Models\CommunityTopic;
use Modules\Community\Models\CommunityReply;
use Modules\Community\Models\CommunityReport;

class CommunityController extends Controller
{
    public function index()
    {
        $topics = CommunityTopic::with('user')
            ->where('status', 'published')
            ->orderByDesc('is_pinned')->latest()->paginate(15);

        return view('community::index', compact('topics'));
    }

    public function show(CommunityTopic $topic)
    {
        abort_unless($topic->status === 'published', 404);
        $topic->increment('views_count');
        $replies = $topic->replies()->with('user')->where('status', 'published')->oldest()->paginate(30);

        return view('community::show', compact('topic', 'replies'));
    }

    public function storeTopic(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'min:10', 'max:12000'],
        ]);

        $base = Str::slug($data['title']) ?: 'discussion';
        $slug = $base.'-'.Str::lower(Str::random(8));

        $topic = CommunityTopic::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'slug' => $slug,
            'body' => $data['body'],
            'status' => 'published',
        ]);

        return redirect()->route('community.show', $topic->slug)->with('success', 'Discussion created.');
    }

    public function storeReply(Request $request, CommunityTopic $topic)
    {
        abort_unless($topic->status === 'published', 404);
        $data = $request->validate(['body' => ['required', 'string', 'min:2', 'max:6000']]);

        CommunityReply::create([
            'topic_id' => $topic->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'status' => 'published',
        ]);

        return back()->with('success', 'Reply posted.');
    }

    public function report(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['topic', 'reply'])],
            'id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::in(['spam', 'harassment', 'misinformation', 'other'])],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        $model = $data['type'] === 'topic' ? CommunityTopic::class : CommunityReply::class;
        abort_unless($model::whereKey($data['id'])->exists(), 404);

        CommunityReport::firstOrCreate([
            'reporter_id' => $request->user()->id,
            'reportable_type' => $model,
            'reportable_id' => $data['id'],
            'reason' => $data['reason'],
        ], [
            'details' => $data['details'] ?? null,
            'status' => 'open',
        ]);

        return back()->with('success', 'Thank you. Your report has been submitted for review.');
    }
}
