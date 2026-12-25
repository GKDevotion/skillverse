<?php
namespace Modules\FocusZoneDisputeSlaInsights\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneDisputeSlaInsightsServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonedisputeslainsights');}
}
