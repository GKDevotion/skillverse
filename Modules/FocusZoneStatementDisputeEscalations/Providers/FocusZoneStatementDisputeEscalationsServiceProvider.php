<?php
namespace Modules\FocusZoneStatementDisputeEscalations\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputeEscalationsServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputeescalations');}
}
