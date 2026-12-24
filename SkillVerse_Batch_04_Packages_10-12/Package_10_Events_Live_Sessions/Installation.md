# Package 10 – Events & Live Sessions

## Purpose
Public event discovery, authenticated registration, attendee-only join links and a learner's event list. This package provides event scheduling and an external meeting-link handoff; it does **not** provide video streaming, recording, calendar sync or an event-authoring admin UI.

## Install
1. Copy `New_Files` into the Laravel project, preserving paths.
2. Add the route include shown in `Updated_Files/Integration_Snippets.md` to `routes/web.php`.
3. Confirm the project has `layouts.public`, `layouts.app`, and the standard `login` route.
4. Run: `php artisan migrate`.
5. Create events through a trusted admin workflow or database seeder, setting `status=published` only after review. Store meeting URLs as HTTPS URLs from a trusted provider.

## Notes
- All event timestamps are stored as application/database datetimes. Set the app timezone to UTC and store the event's IANA timezone separately.
- Join link access is restricted to registered users and a time window.
- Add admin CRUD, approval workflow, reminders and provider allow-listing before production use.
