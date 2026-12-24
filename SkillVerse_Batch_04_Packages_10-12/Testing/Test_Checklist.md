# Batch 04 test checklist

## Static checks
- [ ] Run `php -l` on every new PHP file.
- [ ] Run `php artisan route:list` and confirm route names are unique.
- [ ] Run `php artisan migrate:status`; apply migrations only after backup.

## Events
- [ ] Published events only appear publicly.
- [ ] Guests cannot register or access the session join URL.
- [ ] A registered user can join only during the allowed time window.
- [ ] Capacity is enforced under concurrent registration attempts.
- [ ] Duplicate registration is prevented by the unique constraint.

## Community
- [ ] Guests can read published topics but cannot create or reply.
- [ ] Authenticated members can create topics and replies.
- [ ] Unpublished/deleted topics are not publicly accessible.
- [ ] User content is HTML-escaped in views.
- [ ] Reports are stored once per reporter/content/reason and reviewed by moderators.

## Notifications
- [ ] Users can only view/read their own notifications.
- [ ] Mark-all-read affects only the current user.
- [ ] Disabled notification preference suppresses that type.
- [ ] External action URLs are not redirected to.

## Runtime caveat
PHP syntax checks and ZIP integrity are checked during packaging. Actual MySQL migration and browser tests must be run in your WAMP project because this package cannot access your local database or web server.
