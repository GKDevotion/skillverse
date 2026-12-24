<?php
namespace Modules\InstructorAvailabilityGuard\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class InstructorAvailabilityGuard
{
    /**
     * Call before creating/approving a session in the existing booking workflow.
     * Uses the time-off table from Batch 20 and booking start/end fields where present.
     */
    public function assertRangeAvailable(int $instructorId, string $startsAt, string $endsAt, ?int $ignoreBookingId = null): void
    {
        if (strtotime($endsAt) <= strtotime($startsAt)) {
            throw ValidationException::withMessages(['starts_at' => 'The session end must be after its start.']);
        }

        $blocked = DB::table('instructor_unavailability_periods')
            ->where('instructor_id', $instructorId)
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();

        if ($blocked) {
            throw ValidationException::withMessages(['starts_at' => 'The instructor is marked unavailable during this period.']);
        }

        $query = DB::table('instructor_session_bookings')
            ->where('instructor_id', $instructorId)
            ->whereIn('status', ['pending','approved'])
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt);

        if ($ignoreBookingId) $query->where('id', '!=', $ignoreBookingId);

        if ($query->exists()) {
            throw ValidationException::withMessages(['starts_at' => 'This time overlaps another pending or approved session.']);
        }
    }
}
