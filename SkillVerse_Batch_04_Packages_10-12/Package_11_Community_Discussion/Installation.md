# Package 11 – Community & Discussion

## Purpose
Community topic creation, replies, pagination and member reporting. Content is escaped in Blade output. Report records are queued for moderator review; this package does not include moderator dashboards, automatic sanctions, reactions, private groups or attachments.

## Install
1. Copy `New_Files` into the Laravel project.
2. Add the route include from `Updated_Files/Integration_Snippets.md`.
3. Confirm `layouts.public` and the standard `login` route exist.
4. Run `php artisan migrate`.

## Production safeguards
- Add a moderation queue and moderator-only policies before opening the community publicly.
- Consider requiring email verification and adding spam detection/CAPTCHA for new accounts.
- Define retention, appeals and community guidelines. Never render user-authored HTML as trusted markup.
