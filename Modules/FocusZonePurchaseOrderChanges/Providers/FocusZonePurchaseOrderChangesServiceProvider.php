<?php
namespace Modules\FocusZonePurchaseOrderChanges\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrderChangesServiceProvider extends ServiceProvider {
 public function boot(): void {$this->loadViewsFrom(base_path('Modules/FocusZonePurchaseOrderChanges/Resources/views'),'focuszonepurchaseorderchanges');}
}
