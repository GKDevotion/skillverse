<?php
namespace Modules\FocusZoneStatementDisputeEvidence\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneStatementDisputeEvidenceServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonestatementdisputeevidence');}
}
