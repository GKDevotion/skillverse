<?php
namespace Modules\FocusZonePurchaseOrderMilestones\Providers;use Illuminate\Support\ServiceProvider;
class FocusZonePurchaseOrderMilestonesServiceProvider extends ServiceProvider {public function boot():void{$this->loadViewsFrom(base_path('Modules/FocusZonePurchaseOrderMilestones/Resources/views'),'focuszonepurchaseordermilestones');}}
