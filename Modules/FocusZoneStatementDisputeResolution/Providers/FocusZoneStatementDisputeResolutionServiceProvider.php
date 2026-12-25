<?php
namespace Modules\FocusZoneStatementDisputeResolution\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputeResolutionServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputeresolution');}
}
