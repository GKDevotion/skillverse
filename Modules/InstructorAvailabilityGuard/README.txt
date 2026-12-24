PACKAGE 61 — INSTRUCTOR AVAILABILITY CONFLICT GUARD

Reusable service:
Modules\InstructorAvailabilityGuard\Services\InstructorAvailabilityGuard

Before creating or approving a booking, inject the service and call:
$guard->assertRangeAvailable($instructorId, $startsAt, $endsAt, $bookingIdToIgnore);

The last argument is optional. Call inside the same transaction as the booking
write, and lock the relevant instructor/slot row in the existing workflow to
reduce race conditions.

This expects Batch 20 instructor_unavailability_periods and booking columns
instructor_id, starts_at, ends_at, status. Check your actual Batch 16 schema
before integrating. This package intentionally does not overwrite existing
booking controllers or availability models.
