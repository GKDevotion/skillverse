<?php
namespace Modules\FocusZoneStatementDisputeSla\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputeSlaServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputesla');}
}
