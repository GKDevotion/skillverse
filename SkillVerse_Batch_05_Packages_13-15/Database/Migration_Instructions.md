# Batch 05 migration order

Apply after the previous SkillVerse batches and after `users` exists:
- `2026_12_24_000010_create_advertising_tables.php`
- `2026_12_24_000011_create_analytics_tables.php`
- `2026_12_24_000012_create_platform_settings_table.php`

Run `php artisan migrate` after a database backup. Do not use `migrate:fresh` on an existing database. Check `php artisan migrate:status` first if your local migration history differs.
