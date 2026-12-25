<?php
namespace Modules\FocusZoneSuppliers\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneSuppliersServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneSuppliers/Resources/views'),'focuszonesuppliers');}
}
