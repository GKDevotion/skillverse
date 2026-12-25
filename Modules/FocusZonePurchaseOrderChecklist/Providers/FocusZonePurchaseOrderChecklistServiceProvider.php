<?php
namespace Modules\FocusZonePurchaseOrderChecklist\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrderChecklistServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(base_path('Modules/FocusZonePurchaseOrderChecklist/Resources/views'),'focuszonepurchaseorderchecklist');}
}
