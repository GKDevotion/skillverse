<?php

namespace Modules\FocusInsights\Providers;

use Illuminate\Support\ServiceProvider;

class FocusInsightsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focusinsights');
    }
}
