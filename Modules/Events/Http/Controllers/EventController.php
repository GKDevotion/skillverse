<?php

namespace Modules\Events\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Events\Models\LearningEvent;
use Modules\Events\Models\EventRegistration;

class EventController extends Controller
{
    public function index()
    {
        $events = LearningEvent::query()
            ->where('status', 'published')
            ->where('ends_at', '>=', now())
            ->orderBy('starts_at')
            ->paginate(12);

        return view('events::index', compact('events'));
    }

    public function show(LearningEvent $event)
    {
        abort_unless($event->status === 'published', 404);
        $isRegistered = auth()->check()
            ? $event->registrations()->where('user_id', auth()->id())->exists()
            : false;

        return view('events::show', compact('event', 'isRegistered'));
    }

    public function register(Request $request, LearningEvent $event)
    {
        abort_unless($event->status === 'published', 404);
        abort_if($event->ends_at->isPast(), 422, 'Registration for this event has closed.');

        DB::transaction(function () use ($event, $request) {
            $locked = LearningEvent::query()->whereKey($event->id)->lockForUpdate()->firstOrFail();
            $alreadyRegistered = EventRegistration::query()
                ->where('event_id', $locked->id)
                ->where('user_id', $request->user()->id)
                ->exists();

            if ($alreadyRegistered) {
                return;
            }

            if ($locked->capacity !== null &&
                $locked->registrations()->where('status', 'registered')->count() >= $locked->capacity) {
                abort(422, 'This event is full.');
            }

            EventRegistration::create([
                'event_id' => $locked->id,
                'user_id' => $request->user()->id,
                'status' => 'registered',
            ]);
        });

        return back()->with('success', 'You are registered for this event.');
    }

    public function myEvents(Request $request)
    {
        $registrations = EventRegistration::with('event')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('events::mine', compact('registrations'));
    }

    public function join(Request $request, LearningEvent $event)
    {
        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'registered')
            ->firstOrFail();

        abort_unless($event->status === 'published', 404);
        abort_if($event->starts_at->gt(now()->addMinutes(30)), 403, 'The session link is not available yet.');
        abort_if($event->ends_at->lt(now()), 403, 'This session has ended.');
        abort_unless(filter_var($event->meeting_url, FILTER_VALIDATE_URL), 404);

        return redirect()->away($event->meeting_url);
    }
}
