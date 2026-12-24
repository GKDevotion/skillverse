# SkillVerse – Batch 06 (Packages 16–18)

Additive overlay ZIP containing new module files and integration notes.

## Packages
- 16 – Personalized Recommendations
- 17 – Search & Discovery
- 18 – User Profiles & Achievements

## Installation
1. Back up project and database.
2. Copy each package's `New_Files` into the Laravel project root, preserving paths.
3. Add route includes from `Package_16_Personalized_Recommendations/Updated_Files/Integration_Snippets.md`.
4. Verify the course/article schemas and route names against your installed batches.
5. Run `php artisan migrate`.

Use WAMP/Apache, for example `http://localhost/laravel/skillverse/public`. No Node.js, NPM, Vite or `php artisan serve` is needed.

This batch adds interest-based suggestions, database LIKE search and optional public profile fields. It does not implement AI recommendations, full-text search or public learning-history sharing.
