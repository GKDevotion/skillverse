<?php
namespace Modules\FocusZoneInventoryInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneInventoryInsightsServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneInventoryInsights/Resources/views'),'focuszoneinventoryinsights');}
}
