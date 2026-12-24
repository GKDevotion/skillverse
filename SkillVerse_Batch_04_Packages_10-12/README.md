# SkillVerse – Batch 04 (Packages 10–12)

This is an additive overlay ZIP. It contains only new module files plus integration and installation notes; it does not replace your Laravel project.

## Packages
- Package 10: Events & Live Sessions
- Package 11: Community & Discussion
- Package 12: Notifications & Messaging

## Install
1. Back up your database and project.
2. Copy each package's `New_Files` into the project root, preserving folder structure.
3. Add the three route includes from `Package_10_Events_Live_Sessions/Updated_Files/Integration_Snippets.md`.
4. Run `php artisan migrate` from your project folder.
5. Follow each package's `Installation.md` and the test checklist.

Use WAMP/Apache as usual, for example `http://localhost/laravel/skillverse/public`. No Node.js, NPM, Vite build, or `php artisan serve` is required.

## Dependencies / scope
Requires the existing SkillVerse Laravel app, users table, Blade layouts (`layouts.public`, `layouts.app`) and auth routes. Event creation and community moderation screens are not included. Live sessions use a trusted external meeting URL; no streaming server is included. Notifications are in-app only.
