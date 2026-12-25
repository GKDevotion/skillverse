<?php
namespace Modules\FocusZonePurchasingInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePurchasingInsightsServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZonePurchasingInsights/Resources/views'),'focuszonepurchasinginsights');}
}
