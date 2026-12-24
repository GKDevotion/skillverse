# SkillVerse – Batch 07 (Packages 19–21)

This overlay adds instructor applications, certificates, and referral tracking to the existing SkillVerse Laravel project.

## Packages
- **19 – Instructor & Creator Portal:** instructor profile applications, admin review, approval status.
- **20 – Certificates & Learning Completion:** certificate records, learner certificate page, public verification, printable certificate.
- **21 – Referral Rewards:** personal referral code, referral registration service, qualification hook for platform points.

## Installation order
1. Back up the database and project.
2. Copy each package's `New_Files` into the project root.
3. Add all three route includes to `routes/web.php` (snippets are in each package).
4. Run migrations in order:
   - `php artisan migrate --path=Modules/Instructors/Database/Migrations`
   - `php artisan migrate --path=Modules/Certificates/Database/Migrations`
   - `php artisan migrate --path=Modules/Referrals/Database/Migrations`
5. Complete the integration steps in each package's `Updated_Files/Integration_Snippets.md`.

Use your WAMP browser URL, for example `http://localhost/laravel/skillverse/public`. No Node.js, NPM, Vite, or `php artisan serve` is required.

## Important integration notes
- Admin instructor review routes need the same admin role/permission middleware as your existing admin modules before production.
- Course CRUD is not included because the installed Package 05 course schema must be checked before modifying ownership fields.
- Certificates are issued only from a trusted server-side completion workflow. The package does not trust a learner-submitted completion claim.
- Referral qualification must be called only after verified email confirmation and first verified course completion. Connect the existing Package 09 PointsService using its actual installed signature.
- This batch does not change `.env`, `bootstrap/app.php`, `app/Models/User.php`, or existing migrations.

## Environment
Laravel 13+, PHP 8.3+, MySQL 8+, Bootstrap 5 Blade application.
