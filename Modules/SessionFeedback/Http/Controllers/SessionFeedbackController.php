<?php

namespace Modules\SessionFeedback\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\InstructorBookings\Models\SessionBooking;
use Modules\SessionFeedback\Models\SessionFeedback;

class SessionFeedbackController extends Controller
{
    public function index(Request $request)
    {
        $bookings = SessionBooking::with('slot')
            ->where('learner_id', $request->user()->id)
            ->where('status', 'approved')
            ->whereDoesntHave('feedback')
            ->latest()->paginate(20);
        return view('session-feedback.index', compact('bookings'));
    }

    public function store(Request $request, SessionBooking $booking)
    {
        abort_unless((int) $booking->learner_id === (int) $request->user()->id, 403);
        abort_unless($booking->status === 'approved', 422, 'Only approved bookings can receive feedback.');
        abort_if(optional($booking->slot)->ends_at?->isFuture(), 422, 'Feedback is available after the session ends.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback' => ['nullable', 'string', 'max:3000'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        SessionFeedback::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'learner_id' => $booking->learner_id,
                'instructor_id' => $booking->slot->instructor_id,
                'rating' => $data['rating'],
                'feedback' => $data['feedback'] ?? null,
                'is_public' => (bool) ($data['is_public'] ?? false),
            ]
        );

        return back()->with('success', 'Thank you for your feedback.');
    }
}
