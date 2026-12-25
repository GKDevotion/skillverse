<?php
namespace Modules\FocusZonePurchaseOrderInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrderInsightsServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZonePurchaseOrderInsights/Resources/views'),'focuszonepurchaseorderinsights');}
}
