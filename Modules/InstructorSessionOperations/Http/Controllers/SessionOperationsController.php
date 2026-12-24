<?php

namespace Modules\InstructorSessionOperations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\InstructorAvailability\Models\AvailabilitySlot;
use Modules\InstructorBookings\Models\SessionBooking;

class SessionOperationsController extends Controller
{
    public function learnerCancel(Request $request, SessionBooking $booking)
    {
        abort_unless((int) $booking->learner_id === (int) $request->user()->id, 403);
        abort_unless(in_array($booking->status, ['pending', 'approved'], true), 422, 'This booking cannot be cancelled.');
        abort_if(optional($booking->slot)->starts_at?->isPast(), 422, 'Past sessions cannot be cancelled here.');

        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }

    public function instructorCancel(Request $request, SessionBooking $booking)
    {
        abort_unless((int) $booking->slot()->value('instructor_id') === (int) $request->user()->id, 403);
        abort_unless(in_array($booking->status, ['pending', 'approved'], true), 422, 'This booking cannot be cancelled.');
        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }

    public function instructorComplete(Request $request, SessionBooking $booking)
    {
        abort_unless((int) $booking->slot()->value('instructor_id') === (int) $request->user()->id, 403);
        abort_unless($booking->status === 'approved', 422, 'Only approved bookings can be completed.');
        abort_if(optional($booking->slot)->ends_at?->isFuture(), 422, 'A session can only be marked complete after its end time.');
        $booking->update(['status' => 'completed']);
        return back()->with('success', 'Session marked as completed.');
    }

    public function instructorNoShow(Request $request, SessionBooking $booking)
    {
        abort_unless((int) $booking->slot()->value('instructor_id') === (int) $request->user()->id, 403);
        abort_unless($booking->status === 'approved', 422, 'Only approved bookings can be marked as no-show.');
        abort_if(optional($booking->slot)->ends_at?->isFuture(), 422, 'A session can only be marked no-show after its end time.');
        $booking->update(['status' => 'no_show']);
        return back()->with('success', 'Booking marked as no-show.');
    }
}
