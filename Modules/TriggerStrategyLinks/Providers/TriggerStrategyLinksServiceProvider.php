<?php

namespace Modules\TriggerStrategyLinks\Providers;

use Illuminate\Support\ServiceProvider;

class TriggerStrategyLinksServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'triggerstrategylinks');
    }
}
