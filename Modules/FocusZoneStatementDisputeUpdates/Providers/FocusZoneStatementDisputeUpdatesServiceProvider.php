<?php
namespace Modules\FocusZoneStatementDisputeUpdates\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputeUpdatesServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputeupdates');}
}
