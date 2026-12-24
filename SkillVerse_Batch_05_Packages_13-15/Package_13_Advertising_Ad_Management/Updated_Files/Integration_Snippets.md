# Additive route integration

Add to `routes/web.php` without replacing existing routes:

```php
require base_path('Modules/Advertising/Routes/web.php');
require base_path('Modules/Analytics/Routes/web.php');
require base_path('Modules/Admin/Routes/web.php');
```

Then attach your existing administrator authorization middleware to:
- `admin/advertising/*`
- `admin/analytics/*`
- `admin/dashboard`
- `admin/platform-settings*`

The sample route groups currently require authentication only because the installed project's exact role middleware alias is not assumed.
