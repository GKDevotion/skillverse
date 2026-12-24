# Migration instructions

Take a database backup first. Do not run `php artisan migrate:fresh`.

Run these commands from the project root:

```bash
php artisan migrate --path=Modules/Instructors/Database/Migrations
php artisan migrate --path=Modules/Certificates/Database/Migrations
php artisan migrate --path=Modules/Referrals/Database/Migrations
```

All new string/index sizes are deliberately kept within conservative MySQL index limits. `course_certificates.course_id` is an unsigned bigint without a foreign key until the exact existing course table and key are confirmed.
