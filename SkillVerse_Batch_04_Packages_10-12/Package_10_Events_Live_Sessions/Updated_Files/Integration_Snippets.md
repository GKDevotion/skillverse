# Additive integration snippets

Add these lines to `routes/web.php` after your existing module route includes. Do not replace the file:

```php
require base_path('Modules/Events/Routes/web.php');
require base_path('Modules/Community/Routes/web.php');
require base_path('Modules/Notifications/Routes/web.php');
```

No existing core files or `User` model need to be overwritten. Models use explicit `belongsTo` / `hasMany` relations internally.
