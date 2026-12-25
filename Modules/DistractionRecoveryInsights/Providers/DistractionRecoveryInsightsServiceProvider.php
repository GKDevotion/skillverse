<?php
namespace Modules\DistractionRecoveryInsights\Providers;
use Illuminate\Support\ServiceProvider;
class DistractionRecoveryInsightsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','distractionrecoveryinsights'); }
}
