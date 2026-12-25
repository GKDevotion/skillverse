<?php
namespace Modules\FocusZoneInventory\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneInventoryServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZoneInventory/Resources/views'),'focuszoneinventory');}
}
