<?php
namespace Modules\FocusZonePurchasing\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePurchasingServiceProvider extends ServiceProvider {
 public function boot():void {$this->loadViewsFrom(base_path('Modules/FocusZonePurchasing/Resources/views'),'focuszonepurchasing');}
}
