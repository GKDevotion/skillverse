PACKAGE 51 — SESSION OPERATIONS

Adds cancellation, completion and no-show actions to the instructor session booking workflow.
It reuses instructor_session_bookings and instructor_availability_slots from Packages 46–47.
No migration is required.

Booking status values introduced/used:
pending, approved, declined, cancelled, completed, no_show

Install the route include from INSTALLATION.txt. Add role/policy protection to instructor-only actions.
Learner cancellation is limited to the booking owner and pre-session bookings.
