<?php

namespace Modules\FocusPreferences\Providers;

use Illuminate\Support\ServiceProvider;

class FocusPreferencesServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focuspreferences');
    }
}
