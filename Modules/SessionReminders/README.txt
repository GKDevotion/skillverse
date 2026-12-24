PACKAGE 62 — SESSION REMINDERS

After a booking becomes approved, call:
app(\Modules\SessionReminders\Services\SessionReminderService::class)
  ->scheduleForBooking($bookingId, $learnerId, $instructorId, $startsAt);

Schedule creates 24-hour and 1-hour in-app reminders for both participants.
The dispatcher uses Laravel database notifications; ensure the standard
notifications table migration exists. Failed delivery is marked failed and
must be reviewed/retried deliberately. Do not call scheduling repeatedly with
different reminder keys for the same event.

Run manually for testing:
php artisan skillverse:dispatch-session-reminders

For automation, add the command to your Laravel scheduler and configure the
Windows Task Scheduler to invoke `php artisan schedule:run` every minute.
No Node/NPM/Vite is required.
