<?php

namespace Modules\InstructorBookings\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\InstructorAvailability\Models\AvailabilitySlot;
use Modules\InstructorBookings\Models\SessionBooking;

class BookingController extends Controller
{
    public function available()
    {
        $slots = AvailabilitySlot::query()
            ->where('status', 'open')->where('starts_at', '>', now())
            ->withCount(['bookings as approved_bookings_count' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->orderBy('starts_at')->paginate(20);

        return view('instructor-bookings.available', compact('slots'));
    }

    public function store(Request $request, AvailabilitySlot $slot)
    {
        $data = $request->validate(['learner_message' => ['nullable', 'string', 'max:2000']]);
        abort_unless($slot->status === 'open' && $slot->starts_at->isFuture(), 422, 'This slot is no longer available.');
        abort_if((int) $slot->instructor_id === (int) $request->user()->id, 403, 'You cannot book your own slot.');

        DB::transaction(function () use ($request, $slot, $data) {
            $locked = AvailabilitySlot::whereKey($slot->id)->lockForUpdate()->firstOrFail();
            $approved = SessionBooking::where('availability_slot_id', $locked->id)->where('status', 'approved')->count();
            abort_if($approved >= $locked->capacity, 422, 'This slot is fully booked.');

            SessionBooking::firstOrCreate(
                ['availability_slot_id' => $locked->id, 'learner_id' => $request->user()->id],
                ['status' => 'pending', 'learner_message' => $data['learner_message'] ?? null]
            );
        });

        return back()->with('success', 'Booking request submitted.');
    }

    public function mine(Request $request)
    {
        $bookings = SessionBooking::with('slot')->where('learner_id', $request->user()->id)->latest()->paginate(20);
        return view('instructor-bookings.mine', compact('bookings'));
    }

    public function instructorRequests(Request $request)
    {
        $bookings = SessionBooking::with('slot')
            ->whereHas('slot', fn ($q) => $q->where('instructor_id', $request->user()->id))
            ->latest()->paginate(20);
        return view('instructor-bookings.requests', compact('bookings'));
    }

    public function respond(Request $request, SessionBooking $booking)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,declined'],
            'instructor_response' => ['nullable', 'string', 'max:2000'],
        ]);

        abort_unless((int) $booking->slot()->value('instructor_id') === (int) $request->user()->id, 403);

        DB::transaction(function () use ($booking, $data) {
            $slot = AvailabilitySlot::whereKey($booking->availability_slot_id)->lockForUpdate()->firstOrFail();
            if ($data['status'] === 'approved') {
                $count = SessionBooking::where('availability_slot_id', $slot->id)->where('status', 'approved')->where('id', '!=', $booking->id)->count();
                abort_if($count >= $slot->capacity, 422, 'No remaining capacity for this slot.');
            }
            $booking->update([
                'status' => $data['status'],
                'instructor_response' => $data['instructor_response'] ?? null,
                'responded_at' => now(),
            ]);
        });

        return back()->with('success', 'Booking response saved.');
    }
}
