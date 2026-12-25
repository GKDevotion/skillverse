<?php
namespace Modules\FocusZoneStatementDisputeSlaReports\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputeSlaReportsServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputeslareports');}
}
