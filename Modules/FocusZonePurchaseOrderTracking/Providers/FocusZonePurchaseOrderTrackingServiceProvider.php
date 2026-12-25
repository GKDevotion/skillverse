<?php
namespace Modules\FocusZonePurchaseOrderTracking\Providers;use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrderTrackingServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(base_path('Modules/FocusZonePurchaseOrderTracking/Resources/views'),'focuszonepurchaseordertracking');}}
