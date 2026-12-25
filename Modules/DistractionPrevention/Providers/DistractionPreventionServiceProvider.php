<?php

namespace Modules\DistractionPrevention\Providers;

use Illuminate\Support\ServiceProvider;

class DistractionPreventionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'distractionprevention');
    }
}
