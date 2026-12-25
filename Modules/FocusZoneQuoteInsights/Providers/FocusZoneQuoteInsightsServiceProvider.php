<?php
namespace Modules\FocusZoneQuoteInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneQuoteInsightsServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneQuoteInsights/Resources/views'),'focuszonequoteinsights');}
}
