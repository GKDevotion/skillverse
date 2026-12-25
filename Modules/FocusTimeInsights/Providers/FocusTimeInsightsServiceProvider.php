<?php
namespace Modules\FocusTimeInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusTimeInsightsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views', 'focustimeinsights'); }
}
