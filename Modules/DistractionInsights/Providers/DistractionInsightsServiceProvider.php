<?php
namespace Modules\DistractionInsights\Providers;
use Illuminate\Support\ServiceProvider;
class DistractionInsightsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','distractioninsights'); }
}
