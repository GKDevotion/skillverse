# Batch 06 migration order

Install after the previous SkillVerse batches and after the `users` table:
- `2026_12_24_000013_create_recommendation_tables.php`
- `2026_12_24_000014_create_profile_tables.php`

Package 17 has no migration. Back up first, inspect `php artisan migrate:status`, then run `php artisan migrate`. Do not run `migrate:fresh` on an existing project.
