<?php

namespace Modules\SessionCheckIn\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\InstructorBookings\Models\SessionBooking;

class SessionCheckInController extends Controller
{
    public function issue(Request $request, SessionBooking $booking)
    {
        abort_unless((int) $booking->slot()->value('instructor_id') === (int) $request->user()->id, 403);
        abort_unless($booking->status === 'approved', 422, 'Only approved bookings can receive a check-in code.');
        abort_if(optional($booking->slot)->starts_at?->isFuture(), 422, 'Check-in opens when the session starts.');
        abort_if(optional($booking->slot)->ends_at?->isPast(), 422, 'This session has ended.');

        $code = strtoupper(Str::random(8));
        $booking->forceFill([
            'checkin_code_hash' => Hash::make($code),
            'checkin_expires_at' => now()->addMinutes(30),
            'checked_in_at' => null,
        ])->save();

        return back()->with('checkin_code', $code);
    }

    public function enter(Request $request, SessionBooking $booking)
    {
        abort_unless((int) $booking->learner_id === (int) $request->user()->id, 403);
        abort_unless($booking->status === 'approved', 422, 'Only approved sessions can be checked in.');
        abort_if($booking->checked_in_at, 422, 'You are already checked in.');

        $data = $request->validate(['code' => ['required', 'string', 'size:8']]);
        abort_if(!$booking->checkin_code_hash || !$booking->checkin_expires_at || $booking->checkin_expires_at->isPast(), 422, 'The check-in code is invalid or expired.');
        abort_unless(Hash::check(strtoupper($data['code']), $booking->checkin_code_hash), 422, 'The check-in code is incorrect.');

        $booking->forceFill([
            'checked_in_at' => now(),
            'checkin_code_hash' => null,
            'checkin_expires_at' => null,
        ])->save();

        return back()->with('success', 'Session check-in completed.');
    }
}
