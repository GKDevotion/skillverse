<?php
namespace Modules\ZoneMaintenanceInsights\Providers;
use Illuminate\Support\ServiceProvider;
class ZoneMaintenanceInsightsServiceProvider extends ServiceProvider {
 public function boot(): void {$this->loadViewsFrom(base_path('Modules/ZoneMaintenanceInsights/Resources/views'),'zonemaintenanceinsights');}
}
