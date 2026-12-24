# SkillVerse – Batch 05 (Packages 13–15)

Additive overlay ZIP; contains new files and integration notes only.

## Packages
- 13 – Advertising & Ad Management
- 14 – Analytics & Reporting
- 15 – Admin Dashboard & Platform Settings

## Install
1. Back up the Laravel project and database.
2. Copy each package's `New_Files` into the project root, preserving paths.
3. Add the route includes from `Package_13_Advertising_Ad_Management/Updated_Files/Integration_Snippets.md`.
4. Add your existing admin role/permission middleware to the listed admin routes.
5. Run `php artisan migrate`.

Open through WAMP, for example `http://localhost/laravel/skillverse/public`. No Node.js, NPM, Vite or `php artisan serve` is required.

## Important
The ad manager is for direct sponsorships, not AdSense integration or approval. Analytics is first-party/basic reporting. Admin authorization must be connected to the exact role middleware used in your project before production.
