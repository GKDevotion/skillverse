# Additive route integration

Add to `routes/web.php` without replacing existing content:

```php
require base_path('Modules/Recommendations/Routes/web.php');
require base_path('Modules/Search/Routes/web.php');
require base_path('Modules/Profiles/Routes/web.php');
```

Check the actual course/article schema and route names in your installed project before using the links. No existing core model or bootstrap file is overwritten.
