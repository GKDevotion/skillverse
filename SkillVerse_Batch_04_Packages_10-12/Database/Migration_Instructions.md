# Batch 04 migration order

This batch adds three migrations:
1. `2026_12_24_000007_create_events_tables.php`
2. `2026_12_24_000008_create_community_tables.php`
3. `2026_12_24_000009_create_skillverse_notifications_tables.php`

Install after the earlier SkillVerse batches and after the base `users` table exists. Then run:

```bash
php artisan migrate
```

Do not run `migrate:fresh` on an existing project. Back up the database first. These migrations use short index names and bounded indexed strings to reduce MySQL key-length issues.
