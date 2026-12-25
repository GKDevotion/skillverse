<?php

namespace Modules\FocusEnvironment\Providers;

use Illuminate\Support\ServiceProvider;

class FocusEnvironmentServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusenvironment');
    }
}
