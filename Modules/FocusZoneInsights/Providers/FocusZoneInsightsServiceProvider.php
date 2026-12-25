<?php
namespace Modules\FocusZoneInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneInsightsServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(base_path('Modules/FocusZoneInsights/Resources/views'), 'focuszoneinsights'); }
}
