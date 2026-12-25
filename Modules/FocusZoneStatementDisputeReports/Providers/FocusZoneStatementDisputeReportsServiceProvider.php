<?php
namespace Modules\FocusZoneStatementDisputeReports\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputeReportsServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputereports');}
}
