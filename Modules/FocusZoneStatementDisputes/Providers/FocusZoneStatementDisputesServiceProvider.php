<?php
namespace Modules\FocusZoneStatementDisputes\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputesServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputes');}
}
