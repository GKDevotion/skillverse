<?php

namespace Modules\Surveys\Providers;

use Illuminate\Support\ServiceProvider;

class SurveysServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'surveys');
    }
}
