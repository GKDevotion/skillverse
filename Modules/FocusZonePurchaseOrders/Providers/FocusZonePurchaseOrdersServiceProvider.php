<?php
namespace Modules\FocusZonePurchaseOrders\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrdersServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZonePurchaseOrders/Resources/views'),'focuszonepurchaseorders');}
}
