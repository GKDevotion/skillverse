<?php
namespace Modules\FocusZoneReceivingInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneReceivingInsightsServiceProvider extends ServiceProvider {
 public function boot(): void {$this->loadViewsFrom(base_path('Modules/FocusZoneReceivingInsights/Resources/views'),'focuszonereceivinginsights');}
}
