# Package 12 – Notifications & Messaging

## Purpose
A lightweight in-app notification centre with per-user notification preferences, read state and a service other modules can call. It is not email/SMS/push delivery and does not include real-time WebSocket updates.

## Install
1. Copy `New_Files` into the Laravel project.
2. Add the route include from `Updated_Files/Integration_Snippets.md`.
3. Confirm `layouts.app` and authentication are configured.
4. Run `php artisan migrate`.

## Use from another module
Inject `Modules\Notifications\Services\NotificationService` and call:
`sendInApp($userId, 'course_update', 'Course updated', 'A new lesson is available.', route('courses.index'));`

A preference row with `enabled=false` suppresses that type. If no preference exists, in-app delivery is enabled by default.

## Security
Notifications are scoped to the signed-in owner. Keep `action_url` values internal/trusted; the controller only redirects to URLs beginning with the application's base URL. Add explicit allow-listed notification types and authorization for any future broadcast interface.
