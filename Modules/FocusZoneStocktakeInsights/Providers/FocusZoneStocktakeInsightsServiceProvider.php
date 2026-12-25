<?php
namespace Modules\FocusZoneStocktakeInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStocktakeInsightsServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneStocktakeInsights/Resources/views'),'focuszonestocktakeinsights');}
}
