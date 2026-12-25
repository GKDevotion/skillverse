<?php
namespace Modules\FocusZonePurchaseOrderAging\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrderAgingServiceProvider extends ServiceProvider {
    public function boot(): void { $this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonepurchaseorderaging'); }
}
