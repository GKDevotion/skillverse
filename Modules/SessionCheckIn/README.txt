PACKAGE 53 — SESSION CHECK-IN

Adds hashed, short-lived check-in codes to existing instructor_session_bookings.
The instructor issues an eight-character code during the session; the learner enters it.
The plain code is shown once in the response flash message and is never stored in the database.

Requires Batch 16 Package 47 booking table and the Laravel Hash facade.
The migration only adds missing fields to the existing table. It does not recreate the table.
Add instructor-only policy protection to the issue route before production.
