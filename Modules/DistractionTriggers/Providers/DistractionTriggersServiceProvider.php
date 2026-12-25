<?php

namespace Modules\DistractionTriggers\Providers;

use Illuminate\Support\ServiceProvider;

class DistractionTriggersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'distractiontriggers');
    }
}
