<?php

namespace Modules\InstructorMessaging\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\InstructorDirectory\Models\InstructorDirectoryProfile;
use Modules\InstructorMessaging\Models\InstructorConversation;
use Modules\InstructorMessaging\Models\InstructorMessage;

class InstructorMessagingController extends Controller
{
    private function accessibleConversation(Request $request, int $id): InstructorConversation
    {
        return InstructorConversation::whereKey($id)
            ->where(function ($q) use ($request) {
                $q->where('learner_id', $request->user()->id)
                  ->orWhere('instructor_id', $request->user()->id);
            })->firstOrFail();
    }

    public function index(Request $request)
    {
        $conversations = InstructorConversation::with('messages')
            ->where(function ($q) use ($request) {
                $q->where('learner_id', $request->user()->id)
                  ->orWhere('instructor_id', $request->user()->id);
            })->orderByDesc('last_message_at')->paginate(20);

        return view('instructor-messaging.index', compact('conversations'));
    }

    public function start(Request $request, int $instructorId)
    {
        abort_if($instructorId === (int) $request->user()->id, 422, 'You cannot message yourself.');
        $profile = InstructorDirectoryProfile::where('user_id', $instructorId)->where('status', 'approved')->firstOrFail();
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $conversation = DB::transaction(function () use ($request, $instructorId, $data) {
            $conversation = InstructorConversation::create([
                'learner_id' => $request->user()->id,
                'instructor_id' => $instructorId,
                'subject' => $data['subject'],
                'status' => 'open',
                'last_message_at' => now(),
            ]);
            $conversation->messages()->create([
                'sender_id' => $request->user()->id,
                'body' => $data['body'],
            ]);
            return $conversation;
        });

        return redirect()->route('instructor-messaging.show', $conversation)->with('success', 'Message sent.');
    }

    public function show(Request $request, int $conversation)
    {
        $thread = $this->accessibleConversation($request, $conversation);
        $thread->messages()->where('sender_id', '!=', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);
        $messages = $thread->messages()->with('sender')->orderBy('created_at')->get();

        return view('instructor-messaging.show', compact('thread', 'messages'));
    }

    public function reply(Request $request, int $conversation)
    {
        $thread = $this->accessibleConversation($request, $conversation);
        abort_if($thread->status !== 'open', 422, 'This conversation is closed.');
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        DB::transaction(function () use ($request, $thread, $data) {
            $thread->messages()->create(['sender_id' => $request->user()->id, 'body' => $data['body']]);
            $thread->update(['last_message_at' => now()]);
        });

        return back()->with('success', 'Reply sent.');
    }

    public function close(Request $request, int $conversation)
    {
        $thread = $this->accessibleConversation($request, $conversation);
        $thread->update(['status' => 'closed']);
        return back()->with('success', 'Conversation closed.');
    }
}
