<?php
namespace Modules\ZoneMaintenance\Providers;
use Illuminate\Support\ServiceProvider;
class ZoneMaintenanceServiceProvider extends ServiceProvider {
 public function boot(): void { $this->loadViewsFrom(base_path('Modules/ZoneMaintenance/Resources/views'),'zonemaintenance'); }
}
