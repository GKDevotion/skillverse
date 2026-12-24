# Package 02 – Verification checklist

This is a generated source overlay and has not been executed against the user's local WAMP installation.

- [ ] Composer dependencies install without conflicts.
- [ ] Spatie permission migration runs.
- [ ] Identity migrations run after the users table exists.
- [ ] User model relationships and HasRoles trait are added.
- [ ] Registration creates a user and profile.
- [ ] Login rejects incorrect credentials.
- [ ] Logout invalidates the session.
- [ ] Student dashboard requires authentication.
- [ ] OTP sends only to an existing account and expires.
- [ ] OTP attempt limit is enforced.
- [ ] Social provider callbacks work with valid configured credentials.
- [ ] Instructor application is saved as pending.
- [ ] No instructor publishing permission is granted automatically.
- [ ] `php artisan route:list` shows no duplicate route names.
