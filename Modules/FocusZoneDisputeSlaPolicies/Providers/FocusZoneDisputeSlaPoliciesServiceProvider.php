<?php
namespace Modules\FocusZoneDisputeSlaPolicies\Providers;
use Illuminate\Support\ServiceProvider;
class FocusZoneDisputeSlaPoliciesServiceProvider extends ServiceProvider {
 public function boot():void{$this->loadViewsFrom(__DIR__.'/../Resources/views','focuszonedisputeslapolicies');}
}
