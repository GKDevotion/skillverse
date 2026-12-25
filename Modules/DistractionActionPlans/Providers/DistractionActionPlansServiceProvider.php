<?php

namespace Modules\DistractionActionPlans\Providers;

use Illuminate\Support\ServiceProvider;

class DistractionActionPlansServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'distractionactionplans');
    }
}
